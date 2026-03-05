@extends('layouts.app')

@section('title','Post individual')

@section('content')
    {{-- Clase que contiene la vista detallada de un post específico. --}}
    <a href="{{ route('posts.index') }}">Volver a posts</a>
    <h1>Título: {{ $post->title }}</h1>
    <p>
        <b>Categoría: </b>{{ $post->category }}
    </p>
    <p>
        {{ $post->content }}
    </p>
    <a href="{{ route('posts.edit',$post) }}">Editar Post</a>
    <form action="{{ route('posts.destroy',$post) }}" method="post">
        @csrf
        @method('delete')
        <button type="submit">
            Eliminar post
        </button>

    </form>
@endsection

    <!--  Se pueden utilizar estructuras condicionales de una manera sencilla.  -->
