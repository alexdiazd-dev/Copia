<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Proveedor;
use App\Models\Personalizacion;
use App\Models\Usuario;

class AdminController extends Controller
{
    public function productos() {
        $productos = Producto::with('categoria')->get();
        return view('admin.productos.producto', compact('productos'));
    }
    public function formAgregarProducto() {
        return view('admin.productos.agregarProducto');
    }
    public function storeProducto(Request $request){
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:120',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
    ]);

        $producto = new Producto();
        $producto->nombre = $validatedData['nombre'];
        $producto->descripcion = $validatedData['descripcion'] ?? null;
        $producto->precio = $validatedData['precio'];
        $producto->id_categoria = 1; // ⚠️ Valor temporal (puedes reemplazar con selección desde el formulario)
        $producto->stock = 0;
        $producto->estado = 'Disponible';

        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')->store('productos', 'public');
            $producto->imagen = $imagenPath;
        }

        $producto->save();

        return redirect()
            ->route('admin.productos')
            ->with('success', 'Producto agregado correctamente.');
    }

    public function personalizados() {
        $personalizados = Personalizacion::with(['usuario'])->get();
        return view('admin.personalizados', compact('personalizados'));
    }
    public function pedidos() {
        $pedidos = Pedido::with(['usuario', 'detalles.producto'])->get();
        return view('admin.pedidos', compact('pedidos'));
    }
    public function proveedores() {
        $proveedores = Proveedor::all();
        return view('admin.proveedores', compact('proveedores'));
    }   
    public function categorias() {
        $categorias = Categoria::all();
        return view('admin.categorias', compact('categorias'));
    }
}
