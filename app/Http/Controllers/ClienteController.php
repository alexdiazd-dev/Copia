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
        return view('cliente.personalizados.lista-personalizado');
    }
    public function procesarPago()
    {
        return view('cliente.pasarela-pagos');
    }

    public function nuevaSolicitud()
    {
        // No requiere datos dinámicos por ahora
        return view('cliente.personalizados.form-personalizado');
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

