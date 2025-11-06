<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function productos() {
        return view('admin.productos');
    }
    public function personalizados() {
        return view('admin.personalizados');
    }
    public function pedidos() {
        return view('admin.pedidos');
    }
    public function proveedores() {
        return view('admin.proveedores');
    }   
    public function categorias() {
        return view('admin.categorias');
    }
}
