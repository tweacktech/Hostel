<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function show()
    {
        return view('login');
    }

    public function showAdmin()
    {
        return view('admin.login');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function authenticate(Request $request)
    {
        $this->validate($request, [
            'reg_no'   => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt(['reg_no' => $request->reg_no, 'password' => $request->password])) {
            $user = Auth::user();

            if ($user->isAdmin()) {
                return redirect()->intended('/admin');
            } else {
                return redirect()->intended('/dashboard');
            }
        }
        return redirect()->back()->with('alert', 'Reg number and Password Not Matched');
    }

    public function authenticateAdmin(Request $request)
    {
        $this->validate($request, [
            'email'   => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();

            if ($user->isAdmin()) {
                return redirect()->intended('/admin');
            } else {
                return redirect()->back()->with('alert', 'Access denied. Admin privileges required.');
            }
        }
        return redirect()->back()->with('alert', 'Email and Password Not Matched');
    }

    public function createUser(Request $request)
    {
        $this->validate($request, [
            'email'   => 'required|unique:users,email',
            'surname' => 'required',
            'first_name' => 'required',
            'phone' => 'required',
            'password' => 'required',
            'reg_no' => 'required|unique:users,reg_no'
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'surname' => $request->surname,
            'next_of_kin_phone' => $request->phone,
            'next_of_kin_name' => $request->next_of_kin_name,
            'address' => $request->address,
            'state_of_origin' => $request->state_of_origin,
            'reg_no' => $request->reg_no,
            'department' => $request->department,
            'campus' => $request->campus,
            'gender' => $request->gender,
            'passport' => 'fdfdfdf', //$request->passport,
            'password' => Hash::make($request->password),
            'role' => 'student', // Default role for new registrations
        ]);

        if ($user) {
            Auth::login($user);
            return redirect()->intended('/dashboard');
        }
        return redirect()->back()->with('alert', 'Registration failed. Please try again.');
    }

    public function logout()
    {
        if(auth()->user()->role=='admin'){
            Auth::logout();
            session()->regenerate();
            return redirect()->route('admin.login');
        }
        Auth::logout();
        session()->regenerate();
        return redirect()->route('login');
    }
}
