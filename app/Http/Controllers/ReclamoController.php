<?php

namespace App\Http\Controllers;

use App\Models\Reclamo;
use Illuminate\Http\Request;

class ReclamoController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipoDoc' => 'required|string|max:50',
            'numeroDoc' => 'required|string|max:30',
            'nombres' => 'required|string|max:120',
            'apellidos' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'telefono' => 'required|string|max:30',
            'direccion' => 'required|string|max:255',
            'departamento' => 'required|string|max:100',
            'provincia' => 'required|string|max:100',
            'distrito' => 'required|string|max:100',
            'tipoBien' => 'required|string|max:100',
            'montoReclamado' => 'nullable|numeric|min:0',
            'descripcionBien' => 'required|string',
            'tipoReclamo' => 'required|string|max:100',
            'detalleReclamo' => 'required|string',
            'pedidoCliente' => 'required|string',
        ]);

        $codigoUnico = $this->generarCodigoReclamo();

        $reclamo = Reclamo::create([
            'codigo_reclamo' => $codigoUnico,
            'tipo_doc' => $validated['tipoDoc'],
            'numero_doc' => $validated['numeroDoc'],
            'nombres' => $validated['nombres'],
            'apellidos' => $validated['apellidos'],
            'email' => $validated['email'],
            'telefono' => $validated['telefono'],
            'direccion' => $validated['direccion'],
            'departamento' => $validated['departamento'],
            'provincia' => $validated['provincia'],
            'distrito' => $validated['distrito'],
            'tipo_bien' => $validated['tipoBien'],
            'monto_reclamado' => $validated['montoReclamado'] ?? null,
            'descripcion_bien' => $validated['descripcionBien'],
            'tipo_reclamo' => $validated['tipoReclamo'],
            'detalle_reclamo' => $validated['detalleReclamo'],
            'pedido_cliente' => $validated['pedidoCliente'],
            'estado' => 'Pendiente',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reclamo registrado exitosamente en la base de datos.',
            'codigo_reclamo' => $codigoUnico,
            'data' => $reclamo,
        ], 201);
    }

    private function generarCodigoReclamo(): string
    {
        $anio = date('Y');

        do {
            $codigo = 'REC-' . $anio . '-' . random_int(1000, 9999);
        } while (Reclamo::where('codigo_reclamo', $codigo)->exists());

        return $codigo;
    }
}