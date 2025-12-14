<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ServicioController extends Controller
{
    public function index()
    {
        $servicios = Servicio::all();
        return response()->json($servicios);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'codigo' => 'required|unique:servicios',
            'nombre' => 'required',
            'descripcion' => 'required',
            'destino' => 'required',
            'fecha' => 'required|date',
            'costo' => 'required|numeric|min:0',
        ]);

        $servicio = Servicio::create($request->all());

        return response()->json($servicio, Response::HTTP_CREATED);
    }

    public function show($id)
    {
        $servicio = Servicio::findOrFail($id);
        return response()->json($servicio);
    }

    public function update(Request $request, $id)
    {
        $servicio = Servicio::findOrFail($id);

        $this->validate($request, [
            'codigo' => 'unique:servicios,codigo,' . $id,
            'fecha' => 'date',
            'costo' => 'numeric|min:0',
        ]);

        $servicio->fill($request->all());
        $servicio->save();

        return response()->json($servicio, Response::HTTP_OK);
    }

    public function destroy($id)
    {
        $servicio = Servicio::findOrFail($id);
        $servicio->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}