@extends('template.base')

@section('title', 'Listado de Alumnos')

@section('content')
<h1>Listado de Alumnos</h1>

<table class="table table-hover mt-4 align-middle">
    <thead>
        <tr>
            <th>#</th>
            <th>Foto</th>
            <th>Nombre</th>
            <th>Apellidos</th>
            <th>Correo</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        @foreach($alumnos as $alumno)
        <tr>
            <td>{{ $alumno->id }}</td>
            <td>
                @php
                    $foto = $alumno->fotografia; // p.ej. "images/1.jpg"
                    $existe = $foto ? Storage::disk('public')->exists($foto) : false;
                    $src = $existe ? Storage::url($foto) : asset('assets/img/default-user.png');
                @endphp

                <img src="{{ $src }}?r={{ rand(1,1000) }}"
                    alt="Foto de {{ $alumno->nombre }}"
                    class="rounded-circle shadow-sm"
                    width="60" height="60"
                    style="object-fit: cover;">
            </td>
            <td>{{ $alumno->nombre }}</td>
            <td>{{ $alumno->apellidos }}</td>
            <td>{{ $alumno->correo }}</td>
            <td>
                <a href="{{ route('alumnos.show', $alumno->id) }}" class="btn btn-success btn-sm">Ver</a>
                <a href="{{ route('alumnos.edit', $alumno->id) }}" class="btn btn-warning btn-sm">Editar</a>
                <form style="display:inline;" action="{{ route('alumnos.destroy', $alumno->id) }}" method="post" onsubmit="return confirm('¿Seguro que deseas eliminar este alumno?')">
                    @csrf
                    @method('delete')
                    <input class="btn btn-danger btn-sm" type="submit" value="Eliminar">
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>

    <tfoot>
        <tr>
            <th colspan="5">Total de alumnos:</th>
            <th>{{ count($alumnos) }}</th>
        </tr>
    </tfoot>
</table>

<a href="{{ route('alumnos.create') }}" class="btn btn-primary">Añadir nuevo alumno</a>
@endsection
