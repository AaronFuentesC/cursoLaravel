@extends("layouts.app")

@section('content')
    <h1>Aquí se mostrará el formulario para actualizar un post</h1>

    {{-- Formulario de edición de un post existente. --}}
    <form action="{{ route('posts.update', $post) }}" method="post">

        @csrf
        @method('PUT')
        <label>
            Titulo:
            <input type="text" name="title" value="{{ old('title' , $post->title) }}">
        </label>
        <br>
        <br>
        @error('title')
            <p>{{ $message }}</p>
        @enderror
        <label>
            Slug:
            <input type="text" name="slug" value="{{ old('slug' , $post->slug) }}">
        </label>
        <br>
        <br>
        @error('slug')
            <p>{{ $message }}</p>
        @enderror
        <label>
            Categoría:
            <input type="text" name="category" value="{{ old('category' , $post->category) }}">
        </label>
        <br>
        <br>
        @error('category')
            <p>{{ $message }}</p>
        @enderror
        <label>
            Contenido:
            <textarea name="content">{{ old('content' , $post->content) }}</textarea>
        </label>
        <br>
        <br>
        @error('content')
            <p>{{ $message }}</p>
        @enderror
        <input type="submit" value="Actualizar Post">
    </form>
@endsection