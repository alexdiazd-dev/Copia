<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Proveedor;
use App\Models\Personalizacion;
use App\Models\Usuario;

class AdminController extends Controller
{
    public function productos(Request $request) {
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
        return view('admin.productos.producto', compact('productos', 'productos_totales', 'categorias', 'categoria', 'orden'));
    }
    public function formAgregarProducto() {
        $categorias = Categoria::all();
        return view('admin.productos.agregarProducto', compact('categorias'));
    }
    public function storeProducto(Request $request){
        $validatedData = $request->validate([
            'id_categoria' => 'required|exists:categorias,id_categoria',
            'nombre' => 'required|string|max:120',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'stock' => 'required|integer|min:0',
            'estado' => 'required|in:Disponible,Agotado'
    ]);

        $producto = new Producto();
        $producto->id_categoria = $validatedData['id_categoria'];
        $producto->nombre = $validatedData['nombre'];
        $producto->descripcion = $validatedData['descripcion'] ?? null;
        $producto->precio = $validatedData['precio'];
        $producto->stock = $validatedData['stock'];
        $producto->estado = $validatedData['estado'];

        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')->store('productos', 'public');
            $producto->imagen = $imagenPath;
        }

        $producto->save();

        return redirect()
            ->route('admin.productos')
            ->with('success', '✅ Producto agregado correctamente.');
    }

    public function detalleProducto($id) {
        $producto = Producto::with('categoria')->findOrFail($id);
        return view('admin.productos.detalleProducto', compact('producto'));
    }

    public function formEditarProducto($id) {
        $producto = Producto::findOrFail($id);
        $categorias = Categoria::all();
        return view('admin.productos.editarProducto', compact('producto', 'categorias'));
    }

    public function updateProducto(Request $request, $id) {
        $producto = Producto::findOrFail($id);

        $validatedData = $request->validate([
            'id_categoria' => 'required|exists:categorias,id_categoria',
            'nombre' => 'required|string|max:120',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'stock' => 'required|integer|min:0',
            'estado' => 'required|in:Disponible,Agotado'
        ]);

        $producto->id_categoria = $validatedData['id_categoria'];
        $producto->nombre = $validatedData['nombre'];
        $producto->descripcion = $validatedData['descripcion'] ?? null;
        $producto->precio = $validatedData['precio'];
        $producto->stock = $validatedData['stock'];
        $producto->estado = $validatedData['estado'];

        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior si existe
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }
            $imagenPath = $request->file('imagen')->store('productos', 'public');
            $producto->imagen = $imagenPath;
        }

        $producto->save();

        return redirect()
            ->route('admin.productos')
            ->with('success', '✅ Producto actualizado correctamente.');
    }

        /**
     * Elimina un producto y su imagen (si existe).
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */


    public function eliminarProducto($id) {
        $producto = Producto::findOrFail($id);

        // Eliminar imagen si existe
        if ($producto->imagen) {
            Storage::disk('public')->delete($producto->imagen);
        }

        $producto->delete();

        return redirect()
            ->route('admin.productos')
            ->with('success', '✅ Producto eliminado correctamente.');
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
