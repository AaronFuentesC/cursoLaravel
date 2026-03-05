@extends("layouts.app")

@section('content')
    <h1>Aquí se mostrará el formulario para crear un nuevo post</h1>

    {{-- @if($errors->any())
    <div>
        <h2>Errores:</h2>
        <ul>
            @foreach ($errors->all() as $error)
            <li>
                {{ $error }}
            </li>

            @endforeach
        </ul>
    </div>
    @endif --}}

    {{-- Formulario de creación de un nuevo post. --}}
    <form action="{{ route('posts.store') }}" method="post">

        @csrf
        <label>
            Titulo:
            <input type="text" name="title" value="{{ old('title') }}">
        </label>
        @error('title')
            <p>{{ $message }}</p>
        @enderror
        <br>
        <br>
        <label>
            Slug:
            <input type="text" name="slug" value="{{ old('slug') }}">
        </label>
        @error('slug')
            <p>{{ $message }}</p>
        @enderror
        <br>
        <br>
        <label>
            Categoría:
            <input type="text" name="category" value="{{ old('category') }}">
        </label>
        @error('category')
            <p>{{ $message }}</p>
        @enderror
        <br>
        <br>
        <label>
            Contenido:
            <textarea name="content">{{ old('content') }}</textarea>
        </label>
        @error('content')
            <p>{{ $message }}</p>
        @enderror
        <br>
        <br>
        <input type="submit" value="Crear Post">
    </form>
@endsection