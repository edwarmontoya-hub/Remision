<?php

namespace App\Http\Controllers;

use App\Models\TblUsuario;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(): View
    {
        $usuarios = TblUsuario::orderBy('Primer_apellido')->paginate(20);
        return view('usuarios.index', compact('usuarios'));
    }

    public function create(): View
    {
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'Identificacion' => 'required|string|max:15|unique:tbl_usuario,Identificacion',
            'Tipo_id' => 'nullable|string|max:2',
            'Primer_nombre' => 'nullable|string|max:50',
            'Segundo_nombre' => 'nullable|string|max:50',
            'Primer_apellido' => 'nullable|string|max:50',
            'Segundo_apellido' => 'nullable|string|max:50',
            'Sexo' => 'nullable|string|max:10',
            'Fecha_nacimiento' => 'nullable|date',
            'Direccion' => 'nullable|string|max:50',
            'Telefono' => 'nullable|string|max:15',
            'Celular' => 'nullable|string|max:15',
            'Barrio' => 'nullable|string|max:2',
            'Aseguradora' => 'nullable|string|max:100',
            'Identificacion_cotizante' => 'nullable|string|max:15',
        ]);

        TblUsuario::create($data);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario creado exitosamente');
    }

    public function show(int $id): View
    {
        $usuario = TblUsuario::with('remisiones')->findOrFail($id);
        return view('usuarios.show', compact('usuario'));
    }

    public function edit(int $id): View
    {
        $usuario = TblUsuario::findOrFail($id);
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, int $id)
    {
        $usuario = TblUsuario::findOrFail($id);

        $data = $request->validate([
            'Identificacion' => 'required|string|max:15|unique:tbl_usuario,Identificacion,' . $id . ',Id',
            'Tipo_id' => 'nullable|string|max:2',
            'Primer_nombre' => 'nullable|string|max:50',
            'Segundo_nombre' => 'nullable|string|max:50',
            'Primer_apellido' => 'nullable|string|max:50',
            'Segundo_apellido' => 'nullable|string|max:50',
            'Sexo' => 'nullable|string|max:10',
            'Fecha_nacimiento' => 'nullable|date',
            'Direccion' => 'nullable|string|max:50',
            'Telefono' => 'nullable|string|max:15',
            'Celular' => 'nullable|string|max:15',
            'Barrio' => 'nullable|string|max:2',
            'Aseguradora' => 'nullable|string|max:100',
            'Identificacion_cotizante' => 'nullable|string|max:15',
        ]);

        $usuario->update($data);

        return redirect('remisiones/buscar-actualizar?id=' . $usuario->Identificacion);
    }

    public function destroy(int $id)
    {
        $usuario = TblUsuario::findOrFail($id);
        $usuario->delete();

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario eliminado exitosamente');
    }

    public function buscar(Request $request): View
    {
        $query = $request->get('q');

        $usuarios = TblUsuario::where('Identificacion', 'like', "%{$query}%")
            ->orWhere('Primer_nombre', 'like', "%{$query}%")
            ->orWhere('Primer_apellido', 'like', "%{$query}%")
            ->orderBy('Primer_apellido')
            ->paginate(20);

        return view('usuarios.buscar', compact('usuarios', 'query'));
    }
}