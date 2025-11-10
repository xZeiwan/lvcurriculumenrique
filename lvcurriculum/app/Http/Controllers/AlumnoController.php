<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AlumnoController extends Controller {

    function index(): View {
        $alumnos = Alumno::all();
        return view('alumnos.index', ['alumnos' => $alumnos]);
    }

    function create(): View {
        return view('alumnos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellidos' => 'required|string|max:150',
            'correo' => 'required|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'fecha_nacimiento' => 'nullable|date',
            'nota_media' => 'nullable|numeric|min:0|max:10',
            'experiencia' => 'nullable|string',
            'formacion' => 'nullable|string',
            'habilidades' => 'nullable|string',
            'fotografia' => 'nullable|image|max:2048',
        ]);

        $alumno = new Alumno($request->except('fotografia'));
        $alumno->save();

        $path = $this->upload($request, $alumno->id);

        if ($path) {
            $alumno->fotografia = $path;
            $alumno->save();
        }

        return redirect()->route('alumnos.index')
                        ->with('general', 'Alumno creado correctamente.');
    }

    private function upload(Request $request, $id)
    {
        if ($request->hasFile('fotografia') && $request->file('fotografia')->isValid()) {
            $image = $request->file('fotografia');
            $fileName = $id . '.' . $image->getClientOriginalExtension();

            $path = $image->storeAs('images', $fileName, 'public');
            return $path;
        }

        return null;
    }

    function show(Alumno $alumno): View {
        return view('alumnos.show', ['alumno' => $alumno]);
    }

    function edit(Alumno $alumno): View {
        return view('alumnos.edit', ['alumno' => $alumno]);
    }

    function update(Request $request, Alumno $alumno): RedirectResponse {
        $request->validate([
            'nombre' => 'required|min:3|max:100|string',
            'apellidos' => 'required|min:3|max:150|string',
            'telefono' => 'nullable|max:20',
            'correo' => 'required|email|max:100',
            'fecha_nacimiento' => 'nullable|date',
            'nota_media' => 'nullable|numeric|min:0|max:10',
            'experiencia' => 'nullable|string',
            'formacion' => 'nullable|string',
            'habilidades' => 'nullable|string',
            'fotografia' => 'nullable|image|max:1024',
        ]);

        $result = false;

        try {
            $path = $this->upload($request, $alumno->id);
            if ($path != null) {
                $alumno->fotografia = $path;
            }
            $result = $alumno->update($request->all());
            $message = 'El alumno ha sido actualizado.';
        } catch(\Exception $e) {
            $message = 'Error al actualizar el alumno.';
        }

        $messageArray = ['general' => $message];

        if ($result) {
            return redirect()->route('alumnos.edit', $alumno->id)->with($messageArray);
        } else {
            return back()->withInput()->withErrors($messageArray);
        }
    }

    function destroy(Alumno $alumno): RedirectResponse {
        try {
            if ($alumno->fotografia) {
                Storage::delete('public/' . $alumno->fotografia);
            }
            $result = $alumno->delete();
            $message = 'El alumno ha sido eliminado.';
        } catch(\Exception $e) {
            $result = false;
            $message = 'No se pudo eliminar el alumno.';
        }

        $messageArray = ['general' => $message];

        if ($result) {
            return redirect()->route('alumnos.index')->with($messageArray);
        } else {
            return back()->withInput()->withErrors($messageArray);
        }
    }
}
