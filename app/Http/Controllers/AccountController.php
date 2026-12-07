<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $accounts = User::with(['resident.household', 'creator'])
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->orderByDesc('created_at')
            ->paginate(10)->withQueryString();

        
        $eligible = Resident::with('household')
            ->has('household')
            ->where('age', '>=', 18)
            ->whereNotIn('id', User::whereNotNull('resident_id')->pluck('resident_id'))
            ->orderBy('full_name')
            ->get();

        return view('accounts.index', [
            
            'accounts' => $accounts,
            'eligible' => $eligible,
            'search'   => $search,
            'stats'    => [
                'total'     => User::count(),
                'residents' => User::where('role', 'resident')->count(),
                'eligible'  => $eligible->count(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'resident_id' => ['required', 'integer', 'exists:residents,id'],
            'email'       => ['required', 'email', 'max:190', 'unique:users,email'],
            'password'    => ['required', 'string', 'min:8', 'max:100'],
            'verified'    => ['accepted'],
        ], [
            'resident_id.required' => 'Type a name and choose the registered resident from the list.',
            'verified.accepted'    => 'Please confirm that you verified this person is a registered resident.',
        ]);

        $resident = Resident::findOrFail($data['resident_id']);

        if ($resident->age < 18) {
            return back()->withErrors(['resident_id' => 'Accounts can only be created for residents aged 18 and above.'])
                ->withInput($request->except('password'));
        }

        if (User::where('resident_id', $resident->id)->exists()) {
            return back()->withErrors(['resident_id' => 'This resident already has an account.'])
                ->withInput($request->except('password'));
        }

        User::forceCreate([
            'name'        => $resident->full_name,
            'email'       => $data['email'],
            'password'    => Hash::make($data['password']),
            'role'        => 'resident',            // fixed by the server, never from the form
            'resident_id' => $resident->id,
            'created_by'  => $request->user()->id,
        ]);

        return redirect()->route('accounts.index')
            ->with('success', "Account created for {$resident->full_name}. They can change their password anytime under My Account.");
    }

    public function update(Request $request, User $account)
    {
        abort_unless($account->role === 'resident', 403);

        $data = $request->validate([
            'email'    => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($account->id)],
            'password' => ['nullable', 'string', 'min:8', 'max:100'],
        ]);

        $account->email = $data['email'];

        if (filled($data['password'] ?? null)) {
            $account->password = Hash::make($data['password']);
        }

        $account->save();

        return redirect()->route('accounts.index')->with('success', "Account for {$account->name} was updated.");
    }

    public function destroy(User $account)
    {
        abort_unless($account->role === 'resident', 403);

        $name = $account->name;
        $account->delete();

        return redirect()->route('accounts.index')
            ->with('success', "Account for {$name} was deleted. Their registry record was not changed.");
    }
}