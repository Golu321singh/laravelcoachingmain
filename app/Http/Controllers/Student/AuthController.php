<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('student.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'roll_number' => 'required',
            'dob' => 'required|date'
        ]);

        $student = Student::where('roll_number', $request->roll_number)
            ->where('dob', $request->dob)
            ->first();

        if ($student) {
            Auth::guard('student')->login($student);
            return redirect()->route('student.dashboard');
        }

        return back()->with('error', 'Invalid Roll Number or DOB');
    }

    public function dashboard()
    {
        return "Student Dashboard";
    }

    public function logout()
    {
        Auth::guard('student')->logout();
        return redirect()->route('student.login');
    }
}
