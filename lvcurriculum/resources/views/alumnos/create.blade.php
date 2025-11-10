@extends('template.base')

@section('title', 'Añadir Alumno')

@section('content')
<form action="{{ route('alumnos.store') }}" method="post" enctype="multipart/form-data">
    @csrf

    <div>
        <label for="nombre">Nombre:</label>
        <input class="form-control" required id="nombre" minlength="2" maxlength="100" type="text" name="nombre"
            placeholder="Introduce el nombre" value="{{ old('nombre') }}">
    </div>

    <div>
        <label for="apellidos">Apellidos:</label>
        <input class="form-control" required id="apellidos" minlength="2" maxlength="150" type="text" name="apellidos"
            placeholder="Introduce los apellidos" value="{{ old('apellidos') }}">
    </div>

    <div>
        <label for="telefono">Teléfono:</label>
        <input class="form-control" id="telefono" maxlength="20" type="text" name="telefono"
            placeholder="Número de teléfono" value="{{ old('telefono') }}">
    </div>

    <div>
        <label for="correo">Correo:</label>
        <input class="form-control" required id="correo" type="email" name="correo"
            placeholder="Correo electrónico" value="{{ old('correo') }}">
    </div>

    <div>
        <label for="fecha_nacimiento">Fecha de nacimiento:</label>
        <input class="form-control" id="fecha_nacimiento" type="date" name="fecha_nacimiento"
            value="{{ old('fecha_nacimiento') }}">
    </div>

    <div>
        <label for="nota_media">Nota media:</label>
        <input class="form-control" id="nota_media" type="number" step="0.01" min="0" max="10" name="nota_media"
            placeholder="Introduce la nota media" value="{{ old('nota_media') }}">
    </div>

    <div>
        <label for="experiencia">Experiencia:</label>
        <textarea cols="60" rows="4" class="form-control" id="experiencia" name="experiencia"
            placeholder="Describe la experiencia">{{ old('experiencia') }}</textarea>
    </div>

    <div>
        <label for="formacion">Formación:</label>
        <textarea cols="60" rows="4" class="form-control" id="formacion" name="formacion"
            placeholder="Formación académica">{{ old('formacion') }}</textarea>
    </div>

    <div>
        <label for="habilidades">Habilidades:</label>
        <textarea cols="60" rows="4" class="form-control" id="habilidades" name="habilidades"
            placeholder="Habilidades o aptitudes">{{ old('habilidades') }}</textarea>
    </div>

    <div>
        <label for="fotografia">Fotografía:</label>
        <input class="form-control" id="fotografia" type="file" name="fotografia" accept="image/*" onchange="previewImage(event)">
        <div class="mt-3">
            <img id="preview" src="{{ asset('assets/img/default-user.png') }}" 
                alt="Vista previa" width="140" class="rounded shadow-sm" style="display:block;">
        </div>
    </div>

    <div class="upper-space" style="padding-top: 16px;">
        <input class="btn btn-primary" type="submit" value="Añadir alumno">
    </div>
</form>
@endsection
