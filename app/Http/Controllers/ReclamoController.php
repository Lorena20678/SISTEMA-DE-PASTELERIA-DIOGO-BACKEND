namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reclamo;

class ReclamoController extends Controller
{
    public function store(Request $request)
    {
        // Validar los datos recibidos desde Vue
        $validated = $request->validate([
            'tipoDoc' => 'required|string',
            'numeroDoc' => 'required|string',
            'nombres' => 'required|string',
            'apellidos' => 'required|string',
            'email' => 'required|email',
            'telefono' => 'required|string',
            'direccion' => 'required|string',
            'departamento' => 'required|string',
            'provincia' => 'required|string',
            'distrito' => 'required|string',
            'tipoBien' => 'required|string',
            'montoReclamado' => 'nullable|numeric',
            'descripcionBien' => 'required|string',
            'tipoReclamo' => 'required|string',
            'detalleReclamo' => 'required|string',
            'pedidoCliente' => 'required|string',
        ]);

        // Generar código único de reclamo (Ej: REC-2026-9842)
        $codigoUnico = 'REC-' . date('Y') . '-' . rand(1000, 9999);

        // Guardar en la base de datos mapeando los nombres de atributos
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
            'estado' => 'Pendiente'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reclamo registrado exitosamente en la base de datos.',
            'codigo_reclamo' => $codigoUnico
        ], 201);
    }
}