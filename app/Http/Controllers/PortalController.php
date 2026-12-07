<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Resident;
use App\Models\Responder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PortalController extends Controller
{
    public function incidents(Request $request)
    {
        $resident = $request->user()->resident_id
            ? Resident::with('household')->find($request->user()->resident_id)
            : null;

        return view('portal.incidents', [
            // Residents see the active (pending) reports; resolved history stays with the admins.
            'incidents' => Incident::where('status', 'Pending')->orderByDesc('reported_at')->get(),
            'resident'  => $resident,
        ]);
    }

    public function storeIncident(Request $request)
    {
        $data = $request->validate([
            'title'         => ['required', 'string', 'max:150'],
            'location'      => ['required', 'string', 'max:200'],
            'reporter_name' => ['required', 'string', 'max:120'],
            'contact_phone' => ['required', 'string', 'max:30'],
            'photo'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'photo.max'   => 'The photo must be 5 MB or smaller.',
            'photo.image' => 'Please upload a photo (JPG, PNG or WebP).',
        ]);

        $path = $request->hasFile('photo')
            ? 'storage/' . $request->file('photo')->store('incidents', 'public')
            : null;

        Incident::create([
            'title'         => $data['title'],
            'location'      => $data['location'],
            'reporter_name' => $data['reporter_name'],
            'contact_phone' => $data['contact_phone'],
            'status'        => 'Pending',
            'image_path'    => $path,
            'reported_at'   => now(),
            'user_id'       => $request->user()->id,
        ]);

        return redirect()->route('portal.incidents')
            ->with('success', 'Your report was submitted. Barangay officials can now see it in the incidents log.');
    }

    public function responders()
    {
        return view('portal.responders', ['responders' => Responder::orderBy('id')->get()]);
    }

    public function profile(Request $request)
    {
        $user = $request->user();

        return view('portal.profile', [
            'user'     => $user,
            'resident' => $user->resident_id ? Resident::with('household.residents')->find($user->resident_id) : null,
        ]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.current_password' => 'That is not your current password.',
        ]);

        $request->user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Your password was updated.');
    }
}