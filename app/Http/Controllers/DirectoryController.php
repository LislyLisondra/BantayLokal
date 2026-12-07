<?php

namespace App\Http\Controllers;

use App\Models\Household;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DirectoryController extends Controller
{
    public function index(Request $request)
    {
        $view   = $request->query('view') === 'citizens' ? 'citizens' : 'households';
        $risk   = in_array($request->query('risk'), Household::RISK_LEVELS, true) ? $request->query('risk') : null;
        $search = trim((string) $request->query('search', ''));

        if ($view === 'citizens') {
                       $rows = Resident::with('household')->has('household')
                ->when($search !== '', fn ($q) => $q->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                      ->orWhereHas('household', fn ($h) => $h
                          ->where('family_name', 'like', "%{$search}%")
                          ->orWhere('purok', 'like', "%{$search}%"));
                }))
                ->orderBy('full_name')
                ->paginate(15)->withQueryString();
        } else {
            $rows = Household::withCount('residents')
                ->when($risk, fn ($q) => $q->where('risk_level', $risk))
                ->when($search !== '', fn ($q) => $q->where(function ($q) use ($search) {
                    $q->where('family_name', 'like', "%{$search}%")
                      ->orWhere('purok', 'like', "%{$search}%")
                      ->orWhere('contact_number', 'like', "%{$search}%");
                }))
                ->orderBy('family_name')
                ->paginate(10)->withQueryString();
        }

        $lastNo = Household::max('household_no');

        return view('directory.index', [
            'view'        => $view,
            'risk'        => $risk,
            'search'      => $search,
            'rows'        => $rows,
            'nextNo'      => str_pad((string) (((int) $lastNo) + 1), 5, '0', STR_PAD_LEFT),
            'stats'       => [
                'residents'  => Resident::count(),
                'households' => Household::count(),
                'high_risk'  => Household::where('risk_level', 'High')->count(),
            ],
        ]);
    }

    public function storeHousehold(Request $request)
    {
        $data = $request->validate([
            'household_no'                    => ['required', 'string', 'max:30', 'unique:households,household_no'],
            'family_name'                     => ['required', 'string', 'max:120'],
            'contact_number'                  => ['required', 'string', 'max:30'],
            'risk_level'                      => ['required', 'in:High,Moderate,Low'],
            'purok'                           => ['required', 'string', 'max:60'],
            'street_address'                  => ['required', 'string', 'max:255'],
            'members'                         => ['required', 'array', 'min:1'],
            'members.*.full_name'             => ['required', 'string', 'max:120'],
            'members.*.age'                   => ['required', 'integer', 'min:0', 'max:120'],
            'members.*.gender'                => ['nullable', 'in:Male,Female'],
            'members.*.occupation'            => ['nullable', 'string', 'max:120'],
            'members.*.special_vulnerability' => ['nullable', 'string', 'max:120'],
        ], [
            'members.*.full_name.required' => 'Each family member needs a full name.',
            'members.*.age.required'       => 'Each family member needs an age.',
        ]);

        DB::transaction(function () use ($data) {
            $household = Household::create(collect($data)->except('members')->all());

            $household->residents()->createMany(
                collect($data['members'])->map(fn ($m) => [
                    'full_name'             => $m['full_name'],
                    'age'                   => $m['age'],
                    'gender'                => $m['gender'] ?? null,
                    'occupation'            => $m['occupation'] ?? null,
                    'special_vulnerability' => ($m['special_vulnerability'] ?? '') !== '' ? $m['special_vulnerability'] : 'None',
                ])->all()
            );
        });

        return redirect()->route('directory.index')->with('success', 'Household registered successfully.');
    }
}
