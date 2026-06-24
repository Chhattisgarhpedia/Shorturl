<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class InvitationController extends Controller
{
    public function create(Company $company)
    {
        return view('invitations.create', compact('company'));
    }

    public function store(Request $request, Company $company)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
        ]);

        $token = Str::uuid();

        Invitation::create([
            'company_id' => $company->id,
            'invited_by' => auth()->id(),
            'email' => $request->email,
            'role' => 'admin',
            'token' => $token,
        ]);

        return back()->with(
            'success',
            'Invitation created. Token: '.$token
        );
    }

    public function showRegistrationForm($token)
{
    $invitation = Invitation::where('token', $token)
        ->whereNull('accepted_at')
        ->firstOrFail();

    return view('invitations.register', compact('invitation'));
}

public function register(Request $request, $token)
{
    $invitation = Invitation::where('token', $token)
        ->whereNull('accepted_at')
        ->firstOrFail();

    $request->validate([
        'name' => 'required|string|max:255',
        'password' => 'required|min:8|confirmed',
    ]);


    $user = User::create([
        'company_id' => $invitation->company_id,
        'name' => $request->name,
        'email' => $invitation->email,
        'role' => $invitation->role,
        'password' => Hash::make($request->password),
    ]);

    $invitation->update([
        'accepted_at' => now(),
    ]);

    auth()->login($user);

    return redirect('/dashboard');
}
}