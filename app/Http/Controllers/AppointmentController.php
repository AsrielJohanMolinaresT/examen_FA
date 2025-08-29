<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Http\Requests\AppointmentRequest;
use App\Models\Dentist;
use App\Models\Patient;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $appointments = Appointment::with('dentist', 'patient')->paginate(10);
        return view('appointments.index', compact('appointments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $appointments = new Appointment();
        $dentists = Dentist::all();
        $patients = Patient::all();
        return view('appointments.create', compact('appointments','dentists', 'patients'));


    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AppointmentRequest $request)
    {
        Appointment::create($request->validated());
        return redirect()->route('appointment.index')->with('success', 'Cita creada con éxito');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $appointments = Appointment::find($id);
        return view('appointments.show', compact('appointments'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $appointments = Appointment::find($id);
        $dentists = Dentist::all(); 
        $patients = Patient::all();
        return view('appointments.edit', compact('appointments', 'dentists', 'patients'));


    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AppointmentRequest $request, int $id)
    {
        $appointments = Appointment::find($id);
        $appointments->update($request->validated());
        return redirect()->route('appointment.index')->with('updated', 'Cita actualizada con exito.');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $appointments = Appointment::find($id); 
        $appointments->delete();
        return redirect()->route('appointment.index')->with('deleted', 'Cita eliminada con exito');


    }
}
