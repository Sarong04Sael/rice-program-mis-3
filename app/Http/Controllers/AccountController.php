<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAccountRequest;
use App\Http\Requests\UpdateAccountRequest;
use App\Models\Agency;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    // ── List all accounts ────────────────────────────
    public function index(Request $request)
    {
        $search = $request->input('search');

        $accounts = User::with('agency')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('accounts.index', compact('accounts', 'search'));
    }

    // ── Show create form ─────────────────────────────
    public function create()
    {
        $agencies = Agency::orderBy('name')->get();
        return view('accounts.create', compact('agencies'));
    }

    // ── Store new account ────────────────────────────
    public function store(StoreAccountRequest $request)
    {
        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'agency_id' => $request->agency_id,
        ]);

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Account created successfully.');
    }

    // ── Show edit form ───────────────────────────────
    public function edit(User $account)
    {
        $agencies = Agency::orderBy('name')->get();
        return view('accounts.edit', compact('account', 'agencies'));
    }

    // ── Update account ───────────────────────────────
    public function update(UpdateAccountRequest $request, User $account)
    {
        $data = [
            'name'      => $request->name,
            'email'     => $request->email,
            'role'      => $request->role,
            'agency_id' => $request->agency_id,
        ];

        // Only update password if provided
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $account->update($data);

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Account updated successfully.');
    }

    // ── Disable / Re-enable account ──────────────────
    public function destroy(User $account)
    {
        // Prevent admin from deleting themselves
        if ($account->id === auth()->id()) {
            return redirect()
                ->route('accounts.index')
                ->with('error', 'You cannot disable your own account.');
        }

        // Toggle active status using soft approach
        // We'll just delete for now (can add soft delete later)
        $account->delete();

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Account has been removed.');
    }
}