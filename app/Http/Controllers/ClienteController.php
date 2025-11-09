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
        return view('cliente.pedidos.pedidos-activos');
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
