<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Pago;
use App\Models\Envio;

class PasarelaController extends Controller
{
    /* ============================================================
       CHECKOUT (GET) �+' carga la vista donde estA� TODO
    ============================================================ */
    public function pago()
    {
        try {
            $carrito = session('carrito', []);
            $subtotal = 0;
            $delivery = 6.00;
            $envio = 'Delivery';

            $usuarioNombre = session('nombre');
            $usuarioCorreo = session('correo');
            $usuarioApellido = session('apellido');
            $usuarioTelefono = session('telefono');

            foreach ($carrito as $item) {
                $subtotal += $item['precio'] * $item['cantidad'];
            }

            $total = $subtotal + $delivery;

            return view('cliente.pasarela.pago', compact(
                'carrito',
                'total',
                'subtotal',
                'delivery',
                'envio',
                'usuarioNombre',
                'usuarioCorreo',
                'usuarioApellido',
                'usuarioTelefono'
            ));
        } catch (\Throwable $e) {
            report($e);
            throw $e;
        }
    }


    /* ============================================================
       GUARDAR TODO (ENVA?O + PAGO + PEDIDO)
    ============================================================ */
    public function guardarPago(Request $request)
    {
        try {
            // VALIDACIA"N BASE
            $request->validate([
                'nombre'       => 'required|string',
                'apellidos'    => 'required|string',
                'correo'       => 'required|email',
                'telefono'     => 'required|digits:9',
                'direccion'    => 'required|string',
                'ciudad'       => 'required|string',
                'metodo'       => 'required|in:Yape,Tarjeta,Contra Entrega'
            ]);

            // VALIDACIONES SEGAsN MA%TODO
            if ($request->metodo === 'Tarjeta') {
                $request->validate([
                    'tarjeta_numero' => 'required|digits:16',
                    'tarjeta_nombre' => ['required','regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]+$/'],
                    'tarjeta_fecha'  => ['required','regex:/^(0[1-9]|1[0-2])\/[0-9]{2}$/'],
                    'tarjeta_cvv'    => 'required|digits:3',
                ]);
            }

            if ($request->metodo === 'Contra Entrega') {
                // validaciA3n opcional: efectivo_billete
                $request->validate([
                    'efectivo_billete' => 'nullable|string'
                ]);
            }

            $carrito = session('carrito', []);
            if (empty($carrito)) {
                return redirect()->route('cliente.catalogo')
                    ->with('error', 'Tu carrito está vacío.');
            }

            // CALCULAR TOTAL CON DELIVERY
            $subtotal = 0;
            foreach ($carrito as $item) {
                $subtotal += $item['precio'] * $item['cantidad'];
            }
            $delivery = 6.00;
            $total = $subtotal + $delivery;

            // CREAR PEDIDO
            $pedido = Pedido::create([
                'id_usuario' => session('usuario_id'),
                'total'      => $total,
                'estado'     => 'Pendiente'
            ]);

            // CREAR ENVA?O
            Envio::create([
                'id_pedido'   => $pedido->id_pedido,
                'nombres'     => $request->nombre,
                'apellidos'   => $request->apellidos,
                'telefono'    => $request->telefono,
                'correo'      => $request->correo,
                'direccion'   => $request->direccion,
                'ciudad'      => $request->ciudad,
                'metodo_pago' => $request->metodo,
                'costo_envio' => 6.00,
                'notas'       => $request->notas ?? null,
            ]);

            // CREAR DETALLE
            foreach ($carrito as $item) {
                DetallePedido::create([
                    'id_pedido'   => $pedido->id_pedido,
                    'id_producto' => $item['id'],
                    'cantidad'    => $item['cantidad'],
                    'subtotal'    => $item['precio'] * $item['cantidad'],
                ]);
            }

            // REGISTRAR PAGO
            Pago::create([
                'id_pedido'   => $pedido->id_pedido,
                'metodo_pago' => $request->metodo,
                'monto'       => $total,
            ]);

            // GUARDAR ID DEL PEDIDO PARA CONFIRMACIA"N
            session(['pedido_id' => $pedido->id_pedido]);

            // LIMPIAR CARRITO
            session()->forget('carrito');

            // IR A CONFIRMACIA"N
            return redirect()->route('cliente.pasarela.confirmacion');
        } catch (\Throwable $e) {
            report($e);
            throw $e;
        }
    }


    /* ============================================================
       CONFIRMACIA"N FINAL (GET)
    ============================================================ */
    
    public function confirmacion()
    {
        try {
            $pedidoId = session('pedido_id');

            if (!$pedidoId) {
                return redirect()->route('cliente.catalogo');
            }

            $pedido = Pedido::with(['detalles.producto', 'envio', 'pago'])
                ->find($pedidoId);

            return view('cliente.pasarela.confirmacion', compact('pedido'));
        } catch (\Throwable $e) {
            report($e);
            throw $e;
        }
    }


}
