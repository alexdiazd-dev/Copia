<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PasarelaController extends Controller
{
    /* ============================================================
       PASO 1: FORMULARIO DE ENVÍO (GET)
    ============================================================ */
    public function envio()
    {
        return view('cliente.pasarela.envio');
    }

    /* ============================================================
       PASO 2: MÉTODO DE PAGO (GET)
    ============================================================ */
    public function pagoVista()
    {
        return view('cliente.pasarela.pago');
    }

    /* ============================================================
       PASO 2: PROCESAR EL PAGO (POST)
    ============================================================ */
    public function procesarPago(Request $request)
    {
        /*
            Aquí puedes:
            - Validar datos de tarjeta o método de pago
            - Registrar temporalmente la compra
            - Guardar en BD la orden (cuando tengas tabla 'pedidos')
            - Vaciar carrito si corresponde
        */

        // Ejemplo: podrías guardar algún dato
        // session()->put('pago', $request->all());

        return redirect()->route('cliente.pasarela.confirmacion');
    }

    /* ============================================================
       PASO 3: CONFIRMACIÓN FINAL (GET)
    ============================================================ */
    public function confirmacion()
    {
        return view('cliente.pasarela.confirmacion');
    }
}
