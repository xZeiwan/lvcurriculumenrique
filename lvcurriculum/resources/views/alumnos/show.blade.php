@extends('template.base')

@section('title', $alumno->nombre . ' ' . $alumno->apellidos)

@section('content')
<h1>{{ $alumno->nombre }} {{ $alumno->apellidos }}</h1>
<hr>

@php
    use Illuminate\Support\Facades\Storage;

    $foto = $alumno->fotografia;
    $existe = $foto ? Storage::disk('public')->exists($foto) : false;
    $src = $existe ? Storage::url($foto) : asset('assets/img/default-user.png');
@endphp

<div class="text-center mb-4">
    <img src="{{ $src }}?r={{ rand(1,1000) }}" 
         alt="Foto de {{ $alumno->nombre }}" 
         class="rounded shadow"
         width="200"
         style="object-fit: cover;">
</div>

<div class="row">
    <div class="col-md-6">
        <p><strong>Correo:</strong> {{ $alumno->correo }}</p>
        <p><strong>Teléfono:</strong> {{ $alumno->telefono }}</p>
        <p><strong>Fecha de nacimiento:</strong> {{ $alumno->fecha_nacimiento }}</p>
        <p><strong>Nota media:</strong> {{ $alumno->nota_media }}</p>
    </div>
    <div class="col-md-6">
        <p><strong>Creado:</strong> {{ $alumno->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>Actualizado:</strong> {{ $alumno->updated_at->format('d/m/Y H:i') }}</p>
    </div>
</div>

<hr>

<h4>Experiencia</h4>
<p>{{ $alumno->experiencia ?? 'Sin información' }}</p>

<h4>Formación</h4>
<p>{{ $alumno->formacion ?? 'Sin información' }}</p>

<h4>Habilidades</h4>
<p>{{ $alumno->habilidades ?? 'Sin información' }}</p>

<a href="{{ route('alumnos.index') }}" class="btn btn-secondary mt-3">Volver al listado</a>
@endsection
