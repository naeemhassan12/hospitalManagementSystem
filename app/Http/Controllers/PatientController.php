<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;
use App\Models\Doctor;

class PatientController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        if (!$user || !$user->patient) {
             // Fallback or redirect if patient profile missing
             return view('patient.dashboard', ['appointments' => [], 'doctors' => Doctor::with('user')->get()]);
        }

        $appointments = Appointment::where('patient_id', $user->patient->id)->with('doctor.user')->get();
        $doctors = Doctor::with('user')->get();
        
        return view('patient.dashboard', compact('appointments', 'doctors'));
    }
}
