<?php

namespace App\Http\Controllers;

use App\Models\Paquete;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PaqueteController extends Controller
{
    public function index()
    {
        $paquetes = Paquete::with('servicios')->get();
        return response()->json($paquetes);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'nombre' => 'required|string',
            'servicios_ids' => 'required|array|min:2',
            'servicios_ids.*' => 'integer|exists:servicios,id',
        ]);

        $servicios = Servicio::find($request->input('servicios_ids'));
        
        $paquete = Paquete::create(['nombre' => $request->input('nombre')]);
        
        $paquete->servicios()->attach($servicios->pluck('id'));
        
        $costoFinal = $paquete->calcularCostoTotal();
        $paquete->costo_calculado = $costoFinal;
        $paquete->save();
        
        return response()->json($paquete->load('servicios'), Response::HTTP_CREATED);
    }

    public function show($id)
    {
        $paquete = Paquete::with('servicios')->findOrFail($id);
        return response()->json($paquete);
    }

    public function update(Request $request, $id)
    {
        $paquete = Paquete::findOrFail($id);
        
        $this->validate($request, [
            'servicios_ids' => 'required|array|min:2',
            'servicios_ids.*' => 'integer|exists:servicios,id',
        ]);
        
        $paquete->servicios()->sync($request->input('servicios_ids'));

        $costoFinal = $paquete->calcularCostoTotal(); 
        $paquete->costo_calculado = $costoFinal;
        $paquete->save();

        return response()->json($paquete->load('servicios'), Response::HTTP_OK);
    }

    public function destroy($id)
    {
        $paquete = Paquete::findOrFail($id);
        $paquete->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}