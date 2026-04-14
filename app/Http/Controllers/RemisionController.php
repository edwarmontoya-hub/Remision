<?php

namespace App\Http\Controllers;

use App\Models\Remision;
use App\Models\TblUsuario;
use App\Models\Eps;
use App\Models\Barrio;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RemisionController extends Controller
{
    public function index(): View
    {
        $remisiones = Remision::with('usuario')
            ->orderBy('Fecha_digitacion', 'desc')
            ->paginate(20);

        return view('remisiones.index', compact('remisiones'));
    }

    public function create(Request $request): View
    {
        $identificacion = $request->get('id');
        $usuario = null;

        if ($identificacion) {
            $usuario = TblUsuario::where('Identificacion', $identificacion)->first();
        }

        $eps = Eps::where('Estado', 'Activo')->orderBy('nombre_eps')->get();
        $barrios = Barrio::orderBy('descripcion')->get();

        return view('remisiones.create', compact('usuario', 'eps', 'barrios'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'Identificacion' => 'required|string|max:15',
            'Tipo_id' => 'nullable|string|max:2',
            'Nombre' => 'nullable|string|max:100',
            'Apellido' => 'nullable|string|max:100',
            'Telefono' => 'nullable|string|max:20',
            'Celular' => 'nullable|string|max:20',
            'Direccion' => 'nullable|string|max:100',
            'Barrio' => 'nullable|string|max:50',
            'Aseguradora' => 'nullable|string|max:100',
            'Sexo' => 'nullable|string|max:10',
            'Fecha_nacimiento' => 'nullable|date',
            'Fecha_visita' => 'nullable|date',
            'Programa' => 'nullable|string|max:50',
            'Tipo_afiliacion' => 'nullable|string|max:50',
            'Regimen' => 'nullable|string|max:50',
            'Nivel' => 'nullable|string|max:10',
            'Tipo_usuario' => 'nullable|string|max:50',
            'Nombre_cotizante' => 'nullable|string|max:100',
            'Identificacion_cotizante' => 'nullable|string|max:20',
            'Tipo_id_cotizante' => 'nullable|string|max:5',
            'Observaciones' => 'nullable|string',
            'Usuario_digita' => 'nullable|string|max:50',
        ]);

        $data['Fecha_digitacion'] = now()->toDateString();

        $usuario = TblUsuario::where('Identificacion', $data['Identificacion'])->first();
        if (!$usuario && !empty($data['Nombre']) && !empty($data['Apellido'])) {
            $usuario = TblUsuario::create([
                'Identificacion' => $data['Identificacion'],
                'Tipo_id' => $data['Tipo_id'] ?? null,
                'Primer_nombre' => $data['Nombre'],
                'Segundo_nombre' => $data['Segundo_nombre'] ?? null,
                'Primer_apellido' => $data['Apellido'],
                'Segundo_apellido' => $data['Segundo_apellido'] ?? null,
                'Sexo' => $data['Sexo'] ?? null,
                'Fecha_nacimiento' => $data['Fecha_nacimiento'] ?? null,
                'Direccion' => $data['Direccion'] ?? null,
                'Telefono' => $data['Telefono'] ?? null,
                'Celular' => $data['Celular'] ?? null,
                'Barrio' => $data['Barrio'] ?? null,
                'Aseguradora' => $data['Aseguradora'] ?? null,
            ]);
        }

        Remision::create($data);

        return redirect()->route('remisiones.index')
            ->with('success', 'Remisión creada exitosamente');
    }

    public function show(int $id): View
    {
        $remision = Remision::with('usuario')->findOrFail($id);
        return view('remisiones.show', compact('remision'));
    }

    public function edit(int $id): View
    {
        $remision = Remision::findOrFail($id);
        $eps = Eps::where('Estado', 'Activo')->orderBy('nombre_eps')->get();
        $barrios = Barrio::orderBy('descripcion')->get();

        return view('remisiones.edit', compact('remision', 'eps', 'barrios'));
    }

    public function update(Request $request, int $id)
    {
        $remision = Remision::findOrFail($id);

        $data = $request->validate([
            'Identificacion' => 'required|string|max:15',
            'Tipo_id' => 'nullable|string|max:2',
            'Nombre' => 'nullable|string|max:100',
            'Apellido' => 'nullable|string|max:100',
            'Telefono' => 'nullable|string|max:20',
            'Celular' => 'nullable|string|max:20',
            'Direccion' => 'nullable|string|max:100',
            'Barrio' => 'nullable|string|max:50',
            'Aseguradora' => 'nullable|string|max:100',
            'Sexo' => 'nullable|string|max:10',
            'Fecha_nacimiento' => 'nullable|date',
            'Fecha_visita' => 'nullable|date',
            'Programa' => 'nullable|string|max:50',
            'Tipo_afiliacion' => 'nullable|string|max:50',
            'Regimen' => 'nullable|string|max:50',
            'Nivel' => 'nullable|string|max:10',
            'Tipo_usuario' => 'nullable|string|max:50',
            'Nombre_cotizante' => 'nullable|string|max:100',
            'Identificacion_cotizante' => 'nullable|string|max:20',
            'Tipo_id_cotizante' => 'nullable|string|max:5',
            'Observaciones' => 'nullable|string',
            'Usuario_digita' => 'nullable|string|max:50',
        ]);

        $remision->update($data);

        return redirect()->route('remisiones.index')
            ->with('success', 'Remisión actualizada exitosamente');
    }

    public function destroy(int $id)
    {
        $remision = Remision::findOrFail($id);
        $remision->delete();

        return redirect()->route('remisiones.index')
            ->with('success', 'Remisión eliminada exitosamente');
    }

    public function buscar(Request $request): View
    {
        $query = $request->get('q');

        $remisiones = Remision::with('usuario')
            ->where('Identificacion', 'like', "%{$query}%")
            ->orWhere('Nombre', 'like', "%{$query}%")
            ->orWhere('Apellido', 'like', "%{$query}%")
            ->orderBy('Fecha_digitacion', 'desc')
            ->paginate(20);

        return view('remisiones.buscar', compact('remisiones', 'query'));
    }

    public function estadisticas()
    {
        $totalRemisiones = Remision::count();
        $remisionesPorPrograma = Remision::select('Programa')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('Programa')
            ->orderByDesc('total')
            ->get();

        $remisionesPorFecha = Remision::selectRaw('DATE(Fecha_digitacion) as fecha, COUNT(*) as total')
            ->groupBy('fecha')
            ->orderByDesc('fecha')
            ->limit(30)
            ->get();

        return view('remisiones.estadisticas', compact('totalRemisiones', 'remisionesPorPrograma', 'remisionesPorFecha'));
    }

    public function buscarActualizar(Request $request): View|RedirectResponse
    {
        $identificacion = $request->get('id');
        
        if (!$identificacion) {
            return view('remisiones.buscar-actualizar');
        }

        $usuario = TblUsuario::where('Identificacion', $identificacion)->first();
        $remisiones = collect();
        $mostrarCrear = false;

        if ($usuario) {
            $remisiones = Remision::where('Identificacion', $identificacion)
                ->orderBy('Fecha_digitacion', 'desc')
                ->get();
        } else {
            $remisionExistente = Remision::where('Identificacion', $identificacion)->first();
            if ($remisionExistente) {
                $mostrarCrear = false;
            } else {
                $mostrarCrear = true;
            }
        }

        $eps = Eps::where('Estado', 'Activo')->orderBy('nombre_eps')->get();
        $barrios = Barrio::orderBy('descripcion')->get();
        
        $barrioNombre = null;
        if ($usuario && $usuario->Barrio) {
            $barrio = $barrios->firstWhere('codigo', $usuario->Barrio);
            if ($barrio) {
                $barrioNombre = $barrio->descripcion;
            }
        }

        return view('remisiones.buscar-actualizar', compact('usuario', 'remisiones', 'identificacion', 'mostrarCrear', 'eps', 'barrios', 'barrioNombre'));
    }

    public function crearUsuarioRemision(Request $request): RedirectResponse|View
    {
        $identificacion = $request->get('id');
        
        if ($request->isMethod('POST')) {
            $data = $request->validate([
                'Identificacion' => 'required|string|max:15',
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
            ]);

            TblUsuario::create($data);
            return redirect()->route('remisiones.buscar-actualizar', ['id' => $data['Identificacion']])
                ->with('success', 'Usuario creado exitosamente');
        }

        $eps = Eps::where('Estado', 'Activo')->orderBy('nombre_eps')->get();
        $barrios = Barrio::orderBy('descripcion')->get();

        return view('remisiones.crear-usuario', compact('identificacion', 'eps', 'barrios'));
    }
}