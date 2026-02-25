<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after:now',
        ]);

        $user = Auth::user();
        if (!$user || !$user->patient) {
            return response()->json(['error' => 'Patient profile not found.'], 403);
        }

        $appointment = new Appointment();
        $appointment->patient_id = $user->patient->id;
        $appointment->doctor_id = $request->doctor_id;
        $appointment->appointment_date = $request->appointment_date;
        $appointment->status = 'pending';
        $appointment->notes = $request->notes;
        $appointment->save();

        return response()->json(['success' => 'Appointment booked successfully!']);
    }

    public function updateStatus(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->status = $request->status;
        $appointment->save();

        return response()->json(['success' => 'Status updated successfully!']);
    }
}
