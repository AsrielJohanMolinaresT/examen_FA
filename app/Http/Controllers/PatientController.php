<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Http\Requests\PatientRequest;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->paginate(10);
        return view('patients.index', compact('patients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $patients = new Patient(); 
        return view('patients.create', compact('patients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PatientRequest $request)
    {
        Patient::create($request->validated());
        return redirect()->route('patients.index')->with('success', 'Paciente creado con exito');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $patients = Patient::find($id);
        return view('patients.show', compact('patients'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $patients = Patient::find($id);
        return view('patients.edit', compact('patients'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PatientRequest $request, int $id)
    {
        $patients = Patient::find($id);
        $patients->update($request->validated());
        return redirect()->route('patients.index')->with('updated', 'Paciente actualizado con exito');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $patients = Patient::find($id);
        $patients->delete();
        return redirect()->route('patients.index')->with('deleted', 'Paciente eliminado con exito');
    }
}
