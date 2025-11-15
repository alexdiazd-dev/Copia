<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Pedido;

class ClienteController extends Controller
{

    // Catálogo
    public function catalogo(Request $request)
    {
        $categoria = $request->input('categoria', 'todas');
        $orden = $request->input('orden', 'nombre_asc');


        $query = Producto::with('categoria');

        if ($categoria !== 'todas') {
            $query->where('id_categoria', $categoria);
        }

        switch ($orden) {
            case 'precio_asc':
                $query->orderBy('precio', 'asc');
                break;

            case 'precio_desc':
                $query->orderBy('precio', 'desc');
                break;

            case 'nombre_asc':
            default:
                $query->orderBy('nombre', 'asc');
                break;
        }
        $productos = $query->get();
        $productos_totales = $query->count();
        $categorias = Categoria::all();
        return view('cliente.catalogo.productos', compact('productos', 'productos_totales', 'categorias', 'categoria', 'orden'));
        
    }
    public function detalleProducto($id) {
        $producto = Producto::with('categoria')->findOrFail($id);
        return view('cliente.catalogo.ver-detalles', compact('producto'));
    }
    // Pedidos
    public function verPedidos()
    {
        $usuarioId = session('usuario_id');

        // Traer pedidos del usuario correcto
        $pedidos = Pedido::where('id_usuario', $usuarioId)
            ->with(['detalles.producto'])
            ->get()
            ->map(function($pedido) {

                $primerItem = $pedido->detalles->first();

                $pedido->image_url = $primerItem && $primerItem->producto->imagen
                    ? asset('storage/' . $primerItem->producto->imagen)
                    : asset('images/sin-imagen.png');  // imagen por defecto

                $pedido->producto_nombre = $primerItem ? $primerItem->producto->nombre : 'Producto';
                $pedido->cantidad = $primerItem ? $primerItem->cantidad : 1;

                // estado_class dinámico
                $pedido->estado_class = match($pedido->estado) {
                    'Pendiente'     => 'text-warning',
                    'Preparación'   => 'text-info',
                    'Enviado'       => 'text-primary',
                    'Entregado'     => 'text-success',
                    'Cancelado'     => 'text-danger',
                    default         => 'text-secondary',
                };

                // si no existe fecha de entrega
                $pedido->fecha_entrega = $pedido->fecha_pedido;

                return $pedido;
            });

        return view('cliente.pedidos.lista-pedidos', compact('pedidos'));

    }
    
    public function detallesPedidos($id){
    $pedido = Pedido::with(['detalles', 'usuario'])->findOrFail($id);

    return view('cliente.pedidos.pedidos-detalles', compact('pedido'));
    }


    // Productos personalizados
    public function personalizados()
    {
        return view('cliente.personalizados.lista-personalizado');
    }
    public function nuevaSolicitud()
    {
        // No requiere datos dinámicos por ahora
        return view('cliente.personalizados.personalizado-crear');
    }

    public function procesarPago()
    {
        return view('cliente.pasarela-pagos');
    }

    // Simulación de envío del formulario
    public function guardarSolicitud(Request $request)
    {
        // Validamos datos básicos (sin ORM)
        $request->validate([
            'descripcion' => 'required|string|max:500',
            'tamano' => 'required|string',
            'sabor' => 'required|string',
        ]);

        // ⚙️ Simulación de guardado
        // En un futuro aquí se usará Eloquent -> Personalizacion::create([...])
        $datos = $request->all();

        // Mensaje simulado de éxito
        return redirect()
            ->route('cliente.personalizados')
            ->with('success', 'Tu solicitud fue enviada con éxito (simulado).');
    }
}

