<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Treatment;
use App\Http\Requests\TreatmentRequest;
use App\Models\Dentist;

class TreatmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $treatments = Treatment::with('dentist')->paginate(10);
        return view('treatments.index', compact('treatments'));
   
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $treatments = new Treatment();
        $dentists = Dentist::all();
        return view('treatments.create', compact('treatments','dentists'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TreatmentRequest $request)
    {
        Treatment::create($request->validated());
        return redirect()->route('treatments.index')->with('success', 'Tratamiento creado con éxito');
    
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $treatments = Treatment::find($id);
        return view('treatments.show', compact('treatments'));
    
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $treatments = Treatment::find($id);
        $dentists = Dentist::all(); 
        return view('treatments.edit', compact('treatments', 'dentists'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TreatmentRequest $request, int $id)
    {
        $treatments = Treatment::find($id);
        $treatments->update($request->validated());
        return redirect()->route('treatments.index')->with('updated', 'Tratamiento actualizado con exito.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $treatments = Treatment::find($id); 
        $treatments->delete();
        return redirect()->route('treatments.index')->with('deleted', 'Tratamiento eliminado con exito');

    }
}
