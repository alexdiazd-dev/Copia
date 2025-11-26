<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Usuario;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('registro');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:80',
            'apellido' => 'required|string|max:80',
            'correo' => 'required|email|unique:usuarios,correo',
            'telefono' => 'required|string|min:9|max:9',
            'contraseña' => 'required|string|min:6|confirmed',
        ]);

        $usuario = new Usuario();
        $usuario->id_rol = 2; 
        $usuario->nombre = $validated['nombre'];
        $usuario->apellido = $validated['apellido'];
        $usuario->correo = $validated['correo'];
        $usuario->telefono = $validated['telefono'];
        $usuario->contraseña = Hash::make($validated['contraseña']);
        $usuario->save();

        return redirect()->route('login')->with('success', 'Cuenta creada correctamente. Ahora puedes iniciar sesión.');
    }

    public function showLogin(Request $request)
    {
        // Solo registrar URL previa si el usuario no está autenticado
        if (!session()->has('usuario_id')) {
            $back = $request->query('back');

            // Si viene codificada (urlencode) la dejamos tal cual; validamos que no sea la misma página de login
            if ($back) {
                $decoded = urldecode($back);
                // Evitar almacenar la página de login o rutas potencialmente vacías
                if ($decoded && !str_contains($decoded, '/login')) {
                    session(['return_to' => $decoded]);
                }
            } else {
                // Fallback: usar la URL previa del navegador si es distinta del login
                $prev = url()->previous();
                if ($prev && !str_contains($prev, '/login')) {
                    session(['return_to' => $prev]);
                }
            }
        }
        return view('login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'correo' => 'required|email',
            'contraseña' => 'required|string'
        ]);

        $usuario = Usuario::where('correo', $validated['correo'])->first();

        if ($usuario && Hash::check($validated['contraseña'], $usuario->contraseña)) {
            session([
                'usuario_id' => $usuario->id_usuario,
                'nombre' => $usuario->nombre,
                'apellido' => $usuario->apellido,
                'correo' => $usuario->correo,
                'rol' => $usuario->id_rol
            ]);

            // Redirección según rol y URL almacenada
            if ($usuario->id_rol == 1) {
                // Administrador siempre al panel
                return redirect()->route('admin.productos')->with('success', 'Bienvenido administrador.');
            }

            // Cliente: intentar volver a la URL almacenada
            $returnTo = session('return_to');
            session()->forget('return_to');

            // Validar que la URL de retorno no sea login ni vacía
            if ($returnTo && !str_contains($returnTo, '/login')) {
                // Permitir sólo rutas internas (mismo host) o paths relativos
                $host = $request->getSchemeAndHttpHost();
                $isSameHost = Str::startsWith($returnTo, $host);
                $isRelative = Str::startsWith($returnTo, '/');
                if ($isSameHost || $isRelative) {
                    return redirect()->to($returnTo)->with('success', 'Bienvenido de nuevo.');
                }
            }
            // Fallback catálogo
            return redirect()->route('cliente.catalogo')->with('success', 'Bienvenido a D’Nokali.');
        }

        return back()->withErrors(['correo' => 'Credenciales incorrectas'])->withInput();
    }

    // 🔹 Cerrar sesión
    public function logout(Request $request)
    {
        $request->session()->flush();         
        $request->session()->invalidate();    
        $request->session()->regenerateToken();

        return redirect()->route('index');
    }
}
