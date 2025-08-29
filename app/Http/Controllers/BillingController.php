<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Billing;
use App\Http\Requests\BillingRequest;
use App\Models\Payment;

class BillingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $billings = Billing::with('payment')->paginate(10);
        return view('billings.index', compact('billings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $billings = new Billing();
        $payments = Payment::all();
        return view('billings.create', compact('billings','payments'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BillingRequest $request)
    {
        Billing::create($request->validated());
        return redirect()->route('billings.index')->with('success', 'Factura creada con éxito');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $billings = Billing::find($id);
        return view('billings.show', compact('billings'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $billings = Billing::find($id);
        $payments = Payment::all(); 
        return view('billings.edit', compact('billings', 'payments'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BillingRequest $request, int $id)
    {
        $billings = Billing::find($id);
        $billings->update($request->validated());
        return redirect()->route('billings.index')->with('updated', 'Factura actualizada con exito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $billings = Billing::find($id); 
        $billings->delete();
        return redirect()->route('billings.index')->with('deleted', 'Factura eliminada con exito');

    }
}
