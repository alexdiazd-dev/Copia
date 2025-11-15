<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Personalizacion;
use App\Models\Usuario;
use App\Models\Proveedor;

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
            'descripcion' => 'nullable|string|min:0|max:500',
            'precio' => 'required|numeric|min:0.1',
            'imagen' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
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
            'descripcion' => 'nullable|string|min:0|max:500',
            'precio' => 'required|numeric|min:0.1',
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
    public function categorias() {
        $categorias = Categoria::withCount('productos')
            ->orderBy('nombre')
            ->get();

        $totales = [
            'total' => $categorias->count(),
            'con_productos' => $categorias->where('productos_count', '>', 0)->count(),
            'productos_asociados' => $categorias->sum('productos_count'),
        ];

        return view('admin.categorias', compact('categorias', 'totales'));
    }

    public function crearCategoria()
    {
        return view('admin.categorias.crear');
    }

    public function storeCategoria(Request $request)
    {
        $validated = $request->validate($this->categoriaRules());

        Categoria::create($validated);

        return redirect()
            ->route('admin.categorias')
            ->with('success', 'Categoria creada correctamente.');
    }

    public function editarCategoria($id)
    {
        $categoria = Categoria::findOrFail($id);

        return view('admin.categorias.editar', compact('categoria'));
    }

    public function updateCategoria(Request $request, $id)
    {
        $categoria = Categoria::findOrFail($id);

        $validated = $request->validate($this->categoriaRules($categoria));

        $categoria->update($validated);

        return redirect()
            ->route('admin.categorias')
            ->with('success', 'Categoria actualizada correctamente.');
    }

    public function eliminarCategoria($id)
    {
        $categoria = Categoria::withCount('productos')->findOrFail($id);

        if ($categoria->productos_count > 0) {
            return redirect()
                ->route('admin.categorias')
                ->with('error', 'No puedes eliminar una categoria con productos asociados.');
        }

        $categoria->delete();

        return redirect()
            ->route('admin.categorias')
            ->with('success', 'Categoria eliminada correctamente.');
    }

    public function proveedores()
    {
        $proveedores = Proveedor::orderBy('nombre')->get();

        $totales = [
            'total' => $proveedores->count(),
            'activos' => $proveedores->where('estado', 'Activo')->count(),
        ];

        return view('admin.proveedores.proveedor', compact('proveedores', 'totales'));
    }

    public function crearProveedor()
    {
        return view('admin.proveedores.crear');
    }

    public function storeProveedor(Request $request)
    {
        $validated = $request->validate($this->proveedorRules());

        Proveedor::create($validated);

        return redirect()
            ->route('admin.proveedores')
            ->with('success', 'Proveedor registrado correctamente.');
    }

    public function editarProveedor($id)
    {
        $proveedor = Proveedor::findOrFail($id);

        return view('admin.proveedores.editar', compact('proveedor'));
    }

    public function updateProveedor(Request $request, $id)
    {
        $proveedor = Proveedor::findOrFail($id);

        $validated = $request->validate($this->proveedorRules($proveedor));

        $proveedor->update($validated);

        return redirect()
            ->route('admin.proveedores')
            ->with('success', 'Proveedor actualizado correctamente.');
    }

    public function eliminarProveedor($id)
    {
        $proveedor = Proveedor::findOrFail($id);
        $proveedor->delete();

        return redirect()
            ->route('admin.proveedores')
            ->with('success', 'Proveedor eliminado correctamente.');
    }

    private function categoriaRules(?Categoria $categoria = null): array
    {
        return [
            'nombre' => [
                'required',
                'string',
                'max:120',
                Rule::unique('categorias', 'nombre')->ignore(
                    $categoria?->id_categoria,
                    'id_categoria'
                ),
            ],
        ];
    }

    private function proveedorRules(?Proveedor $proveedor = null): array
    {   
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'ruc' => [
                'required',
                'digits:11',
                'regex:/^[0-9]+$/',
                Rule::unique('proveedores', 'ruc')->ignore(
                    $proveedor?->id_proveedor,
                    'id_proveedor'
                    ),
                ],

            'correo' => ['required', 'email', 'max:120'],

            'telefono' => [
            'required',
            'digits:9',
            'regex:/^[0-9]+$/',
            ],

            'direccion' => ['required', 'string', 'max:255'],
            'estado' => ['required', 'in:Activo,Inactivo'],
        ];
    }

}
