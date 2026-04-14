<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        $tipos = User::select('tipo')->distinct()->whereNotNull('tipo')->orderBy('tipo')->pluck('tipo');
        return view('auth.login', compact('tipos'));
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'login' => 'required|string',
            'clave' => 'required|string',
            'tipo' => 'required|string',
        ]);

        $tipoInput = $validated['tipo'];
        $tipoInputLower = mb_strtolower($tipoInput, 'UTF-8');
        
        $user = User::where('login', $validated['login'])->first();

        if (!$user) {
            return back()->withErrors(['login' => 'Usuario no encontrado.'])->withInput();
        }

        if (trim($user->clave) !== trim($validated['clave'])) {
            return back()->withErrors(['login' => 'Contraseña incorrecta.'])->withInput();
        }

        $tipoDb = $user->tipo ?? '';
        $tipoDbLower = mb_strtolower(trim($tipoDb), 'UTF-8');

        if (!empty($tipoDbLower) && $tipoDbLower !== $tipoInputLower) {
            return back()->withErrors(['login' => 'El tipo de usuario no coincide. Input: ' . $tipoInputLower . ' vs DB: ' . $tipoDbLower])->withInput();
        }

        $request->session()->put('login_user', $user->login);
        $request->session()->put('user_tipo', $user->tipo);
        
        return to_route('dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('login_user');
        $request->session()->forget('user_tipo');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function dashboard(Request $request)
    {
        if (!$request->session()->get('login_user')) {
            return redirect('/login');
        }
        return view('dashboard');
    }

    public function getUsuarios(Request $request)
    {
        $tipo = $request->get('tipo');
        $tipoLower = mb_strtolower(trim($tipo));
        $usuarios = User::whereRaw('LOWER(tipo) = ?', [$tipoLower])->orderBy('login')->pluck('login');
        return response()->json($usuarios);
    }

    public function showCambiarContrasena(Request $request): RedirectResponse|View
    {
        if (!$request->session()->get('login_user')) {
            return redirect('/login');
        }
        $login = $request->session()->get('login_user');
        $user = User::where('login', $login)->first();
        return view('auth.cambiar-contrasena', compact('user'));
    }

    public function updateContrasena(Request $request): RedirectResponse
    {
        if (!$request->session()->get('login_user')) {
            return redirect('/login');
        }

        $validated = $request->validate([
            'login' => 'required|string',
            'clave_actual' => 'required|string',
            'clave_nueva' => 'required|string|min:4',
            'confirmar_clave' => 'required|string|same:clave_nueva',
        ], [
            'confirmar_clave.same' => 'Las nuevas contraseñas no coinciden.',
        ]);

        $user = User::where('login', $validated['login'])->first();

        if (!$user) {
            return back()->withErrors(['login' => 'Usuario no encontrado.']);
        }

        if (trim($user->clave) !== trim($validated['clave_actual'])) {
            return back()->withErrors(['clave_actual' => 'La contraseña actual no coincide.']);
        }

        $user->clave = $validated['clave_nueva'];
        $user->save();

        return back()->with('success', 'Contraseña actualizada exitosamente.');
    }

    public function listarContrasena(Request $request): RedirectResponse|View
    {
        if (!$request->session()->get('login_user')) {
            return redirect('/login');
        }
        $usuarios = User::orderBy('login')->get();
        return view('auth.listar-contrasena', compact('usuarios'));
    }

    public function actualizarContrasena(Request $request, string $login): RedirectResponse|View
    {
        if (!$request->session()->get('login_user')) {
            return redirect('/login');
        }
        $user = User::where('login', $login)->firstOrFail();
        return view('auth.actualizar-contrasena', compact('user'));
    }

    public function guardarContrasena(Request $request): RedirectResponse
    {
        if (!$request->session()->get('login_user')) {
            return redirect('/login');
        }

        $validated = $request->validate([
            'login' => 'required|string',
            'clave_nueva' => 'required|string|min:4',
            'confirmar_clave' => 'required|string|same:clave_nueva',
        ], [
            'confirmar_clave.same' => 'Las nuevas contraseñas no coinciden.',
        ]);

        $user = User::where('login', $validated['login'])->first();

        if (!$user) {
            return back()->withErrors(['login' => 'Usuario no encontrado.']);
        }

        $user->clave = $validated['clave_nueva'];
        $user->save();

        return redirect()->route('listar-contrasena')->with('success', 'Contraseña actualizada exitosamente.');
    }
}