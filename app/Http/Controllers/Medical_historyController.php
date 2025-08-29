<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medical_history;
use App\Http\Requests\Medical_historyRequest;
use App\Models\Patient;



class Medical_historyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $medical_histories = Medical_history::with('patient')->paginate(10);
        return view('medical_histories.index', compact('medical_histories'));
  
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $medical_histories = new Medical_history();
        $patients = Patient::all();
        return view('medical_histories.create', compact('medical_histories', 'patients'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Medical_historyRequest $request)
    {
        Medical_history::create($request->validated());
        return redirect()->route('medical_histories.index')->with('success', 'Historial medico creado con éxito');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $medical_histories = Medical_history::find($id);
        return view('medical_histories.show', compact('medical_histories'));
   
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $medical_histories = Medical_history::find($id);
        $patients = Patient::all();
        return view('medical_histories.edit', compact('medical_histories', 'patients'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Medical_historyRequest $request, int $id)
    {
        $medical_histories = Medical_history::find($id);
        $medical_histories->update($request->validated());
        return redirect()->route('medical_histories.index')->with('updated', 'Histirial medico actualizado con exito.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $medical_histories = Medical_history::find($id); 
        $medical_histories->delete();
        return redirect()->route('medical_histories.index')->with('deleted', 'Historial medico eliminada con exito');

    }
}
