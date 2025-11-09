<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClienteController extends Controller
{

    // Catálogo
    public function catalogo()
    {
        return view('cliente.catalogo');
    }
    // Pedidos
    public function verPedidos()
    {
        // Vista unificada de "Mis pedidos" (solo listado)
        return view('cliente.pedidos.index');
    }

    // Productos personalizados
    public function personalizados()
    {
        return view('cliente.personalizado');
    }
    public function procesarPago()
    {
        return view('cliente.pasarela-pagos');
    }
}
