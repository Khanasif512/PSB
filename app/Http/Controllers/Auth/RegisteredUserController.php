<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $users = User::get();
        return view('auth.register', compact('users'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:' . User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],

        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password ?? '12345'),
        ]);

        return redirect()->back()->with('success', 'User Create Successfully');
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255',   Rule::unique('users')->ignore($id)],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($id)],

        ]);
        $user = User::findOrFail($id);
        $user->update([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password ?? '12345'),
        ]);

        return redirect()->back()->with('success', 'User Update Successfully');
    }
    public function edit($id)
    {
        $editUsers = User::find($id);
        $users = User::all();

        return view('auth.register', compact('editUsers', 'users'));
    }
    public function delete($id)
    {
        $user = User::findOrFail($id);

        if ($user->username === 'superadmin') {
            return redirect()->back()->with('error', 'Superadmin cannot be deleted!');
        }

        $user->delete();
        return redirect()->back()->with('success', 'User Delete Successfully');
    }
}
