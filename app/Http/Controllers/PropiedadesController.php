<?php

namespace App\Http\Controllers;

use App\Models\Propiedades;
use App\Models\Zona;
use Illuminate\Http\Request;

class PropiedadesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $propiedade = Propiedades::all();
        return view('propiedades.index', compact('propiedade'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $zonas = Zona::all();
        return view('propiedades.create', compact('zonas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'direccion' => 'required',
            'precio_alquiler'=> 'required|numeric',
            'habitaciones' => 'required|min:1',
            'zona_id' => 'required|exists:zonas,id'
        ]);

        Propiedades::create($request->all());
        return redirect()->route('propiedades.index')->with('success', 'Propiedad registrada');
    }

    /**
     * Display the specified resource.
     */
    public function show(Propiedades $propiedades)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Propiedades $propiedades)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Propiedades $propiedades)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Propiedades $propiedades)
    {
        //
    }
}
