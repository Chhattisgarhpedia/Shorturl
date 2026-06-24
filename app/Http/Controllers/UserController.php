<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function create()
    {
        return view('users.invite');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:invitations,email',
            'role' => 'required|in:admin,member',
        ]);

       $token = Str::uuid();

        Invitation::create([
            'company_id' => auth()->user()->company_id,
            'invited_by' => auth()->id(),
            'email' => $request->email,
            'role' => $request->role,
            'token' => $token,
        ]);

        return back()->with('success', 'Invitation created. Token: '.$token);
    }
}