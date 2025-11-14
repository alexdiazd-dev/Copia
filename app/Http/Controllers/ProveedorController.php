<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProveedorController extends Controller
{
    public function index()
    {
        $proveedores = Proveedor::orderBy('nombre')->get();

        $totales = [
            'total' => $proveedores->count(),
            'activos' => $proveedores->where('estado', 'Activo')->count(),
        ];

        return view('admin.proveedores', compact('proveedores', 'totales'));
    }

    public function create()
    {
        return view('admin.proveedores.crear');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        Proveedor::create($validated);

        return redirect()
            ->route('admin.proveedores')
            ->with('success', 'Proveedor registrado correctamente.');
    }

    public function edit(Proveedor $proveedor)
    {
        return view('admin.proveedores.editar', compact('proveedor'));
    }

    public function update(Request $request, Proveedor $proveedor)
    {
        $validated = $request->validate($this->rules($proveedor));

        $proveedor->update($validated);

        return redirect()
            ->route('admin.proveedores')
            ->with('success', 'Proveedor actualizado correctamente.');
    }

    public function destroy(Proveedor $proveedor)
    {
        $proveedor->delete();

        return redirect()
            ->route('admin.proveedores')
            ->with('success', 'Proveedor eliminado correctamente.');
    }

    private function rules(?Proveedor $proveedor = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'ruc' => [
                'required',
                'string',
                'max:15',
                Rule::unique('proveedores', 'ruc')->ignore(
                    $proveedor?->id_proveedor,
                    'id_proveedor'
                ),
            ],
            'correo' => ['nullable', 'email', 'max:120'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'estado' => ['required', 'in:Activo,Inactivo'],
        ];
    }
}
