<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dentist;
use App\Http\Requests\DentistRequest;

class DentistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dentists = Dentist::latest()->paginate(10);
        return view('dentists.index', compact('dentists'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $dentists = new Dentist(); 
        return view('dentists.create', compact('dentists'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DentistRequest $request)
    {
        Dentist::create($request->validated());
        return redirect()->route('dentists.index')->with('success', 'Dentista creado con exito');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $dentists = Dentist::find($id);
        return view('dentists.show', compact('dentists'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $dentists = Dentist::find($id);
        return view('dentists.edit', compact('dentists'));


    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DentistRequest $request, int $id)
    {
        $dentists = Dentist::find($id);
        $dentists->update($request->validated());
        return redirect()->route('dentists.index')->with('updated', 'Dentista actualizado con exito');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $dentists = Dentist::find($id);
        $dentists->delete();
        return redirect()->route('dentists.index')->with('deleted', 'Dentista eliminado con exito');


    }
}
