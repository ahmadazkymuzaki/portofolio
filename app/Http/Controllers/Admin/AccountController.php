<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $securityLogs = ActivityLog::where('user_id', $user->id)
            ->whereIn('module', ['Authentication', 'Account & Security'])
            ->orderByDesc('created_at')
            ->limit(12)
            ->get();

        return view('admin.account.edit', compact('user', 'securityLogs'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->update($validated);

        ActivityLog::record('account_updated', 'Account & Security', 'Updated administrator name or email.', $user);

        return redirect()->route('admin.account.edit')
            ->with('success', 'Administrator profile updated.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        ActivityLog::record('password_changed', 'Account & Security', 'Changed administrator password.', $user);

        return redirect()->route('admin.account.edit')
            ->with('success', 'Password changed safely.');
    }
}
