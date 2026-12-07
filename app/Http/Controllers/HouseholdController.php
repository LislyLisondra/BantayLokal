<?php

namespace App\Http\Controllers;

use App\Models\Household;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class HouseholdController extends Controller
{
    /** JSON used by the household record popup (read-only view). */
    public function show(Household $household)
    {
        $members = $household->residents()->orderByDesc('age')->get();

        return response()->json([
            'title'   => $household->family_name . ' Family – Household',
            'address' => "{$household->household_no}, {$household->purok}, {$household->street_address}",
            'contact' => $household->contact_number,
            'risk'    => $household->risk_level,
            'members' => $members->map(fn($m) => [
                'name'       => $m->full_name,
                'age'        => $m->age,
                'gender'     => $m->gender ?? '—',
                'occupation' => $m->occupation ?? '—',
                'needs'      => $m->special_vulnerability,
            ])->values(),
        ]);
    }

    /** JSON used to fill the Edit form. */
    public function edit(Household $household)
    {
        return response()->json([
            'household_no'   => $household->household_no,
            'family_name'    => $household->family_name,
            'contact_number' => $household->contact_number,
            'risk_level'     => $household->risk_level,
            'purok'          => $household->purok,
            'street_address' => $household->street_address,
            'members'        => $household->residents()->orderBy('id')->get()->map(fn($m) => [
                'id'                    => $m->id,
                'full_name'             => $m->full_name,
                'age'                   => $m->age,
                'gender'                => $m->gender,
                'occupation'            => $m->occupation,
                'special_vulnerability' => $m->special_vulnerability,
            ])->values(),
        ]);
    }

    public function update(Request $request, Household $household)
    {
        $data = $request->validate([
            'household_no'                    => ['required', 'string', 'max:30', Rule::unique('households', 'household_no')->ignore($household->id)],
            'family_name'                     => ['required', 'string', 'max:120'],
            'contact_number'                  => ['required', 'string', 'max:30'],
            'risk_level'                      => ['required', 'in:High,Moderate,Low'],
            'purok'                           => ['required', 'string', 'max:60'],
            'street_address'                  => ['required', 'string', 'max:255'],
            'members'                         => ['required', 'array', 'min:1'],
            'members.*.id'                    => ['nullable', 'integer'],
            'members.*.full_name'             => ['required', 'string', 'max:120'],
            'members.*.age'                   => ['required', 'integer', 'min:0', 'max:120'],
            'members.*.gender'                => ['nullable', 'in:Male,Female'],
            'members.*.occupation'            => ['nullable', 'string', 'max:120'],
            'members.*.special_vulnerability' => ['nullable', 'string', 'max:120'],
        ], [
            'members.*.full_name.required' => 'Each family member needs a full name.',
            'members.*.age.required'       => 'Each family member needs an age.',
        ]);

        DB::transaction(function () use ($data, $household) {
            $household->update(collect($data)->except('members')->all());

            $keep = [];
            foreach ($data['members'] as $m) {
                $payload  = $this->memberPayload($m);
                // find() on the relation guarantees the member belongs to THIS household
                $existing = filled($m['id'] ?? null) ? $household->residents()->find($m['id']) : null;

                if ($existing) {
                    $existing->update($payload);
                    User::where('resident_id', $existing->id)->update(['name' => $payload['full_name']]);
                    $keep[] = $existing->id;
                } else {
                    $keep[] = $household->residents()->create($payload)->id;
                }
            }

            
            $removed = $household->residents()->whereNotIn('id', $keep)->pluck('id');
            User::whereIn('resident_id', $removed)->update(['resident_id' => null]);
            $household->residents()->whereNotIn('id', $keep)->delete();
        });

        return redirect()->route('directory.index')
            ->with('success', "The {$household->family_name} household was updated.");
    }

    public function destroy(Household $household)
    {
        $name = $household->family_name;

        DB::transaction(function () use ($household) {
            $memberIds = $household->residents()->pluck('id');

            User::whereIn('resident_id', $memberIds)->update(['resident_id' => null]);
            $household->residents()->delete();
            $household->delete();
        });

        return redirect()->route('directory.index')
            ->with('success', "The {$name} household and its members were deleted.");
    }

    private function memberPayload(array $m): array
    {
        return [
            'full_name'             => trim($m['full_name']),
            'age'                   => $m['age'],
            'gender'                => $m['gender'] ?? null,
            'occupation'            => $m['occupation'] ?? null,
            'special_vulnerability' => filled($m['special_vulnerability'] ?? null) ? $m['special_vulnerability'] : 'None',
        ];
    }
}
