<?php

namespace App\Http\Controllers;
use App\Models\Evidencia;
use Illuminate\Http\Request;
use App\Http\Requests\EvidenciaRequest;

class EvidenciaController extends Controller
{
    public function show($id) {
        $evidencia = Evidencia::findOrFail($id);
        return view('evidencias.show', ['titulo' => 'Evidencia ' .$id, 'evidencias' => $evidencia, 'id' => $id]);
    }

    public function index(Request $request) {
        $evidencias = Evidencia::all();
        $estado = $request->input('estado');
        if (isset($estado)) {
            $evidencias = Evidencia::all()->where('estado_validacion', $estado);
        }
        return view('evidencias.index', ['titulo' => 'Listado de evidencias', 'evidencias' => $evidencias]);
    }

    public function create() {
        return view('evidencias.create', ['titulo' => 'Nueva evidencia']);
    }

    public function edit($id) {
        $evidencia = Evidencia::findOrFail($id);
        return view('evidencias.edit', ['titulo' => 'Modificar evidencia '.$id, 'id' => $id, 'evidencias' => $evidencia]);
    }

    public function store(EvidenciaRequest $request){
        $datos = $request->validated();
        return redirect()->route('evidencias.index')->with('mensaje', 'Evidencia «'. $datos['descripcion'] .'» creada.');
    }

    public function update(EvidenciaRequest $request, $id){
        $evidencia = Evidencia::findOrFail($id);
        $datos = $request->validated();
        return redirect()->route('evidencias.show', ['id' => $id])->with('mensaje', 'Evidencia «'. $datos['descripcion'] .'» actualizada.');
    }
}
