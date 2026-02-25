<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;

class DoctorController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        if (!$user || !$user->doctor) {
            return redirect('/')->with('error', 'Doctor profile not found.');
        }

        $appointments = Appointment::where('doctor_id', $user->doctor->id)->with('patient.user')->get();
        return view('doctor.dashboard', compact('appointments'));
    }
}
