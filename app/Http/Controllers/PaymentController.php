<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Http\Requests\PaymentRequest;
use App\Models\Patient;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payments = Payment::with('patient')->paginate(10);
        return view('payments.index', compact('payments'));
   
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $payments = new Payment();
        $patients = Patient::all();
        return view('payments.create', compact('payments','patients'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PaymentRequest $request)
    {
        Payment::create($request->validated());
        return redirect()->route('payments.index')->with('success', 'Pago creada con éxito');
   
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $payments = Payment::find($id);
        return view('payments.show', compact('payments'));
   
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $payments = Payment::find($id); 
        $patients = Patient::all();
        return view('payments.edit', compact('payments','patients'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PaymentRequest $request, int $id)
    {
        $payments = Payment::find($id);
        $payments->update($request->validated());
        return redirect()->route('payments.index')->with('updated', 'Pago actualizado con exito.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $payments = Payment::find($id); 
        $payments->delete();
        return redirect()->route('payments.index')->with('deleted', 'Pago eliminado con exito');

    }
}
