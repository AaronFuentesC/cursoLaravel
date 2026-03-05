@extends("layouts.app")
@section('title','Todos los posts')
@section('content')
    {{-- Página de inicio de los posts, en la que se van a mostrar todos estos. --}}
    <h1 class="text-4xl">Aquí se mostrarán todos los posts</h1>
    <a href="{{ route('posts.create') }}">Nuevo post</a>
    <!--
    <x-alert2 type="warning">
        <x-slot name="title">
            Aviso!
        </x-slot>
        Esta página todavía no cuenta con ningún post
    </x-alert2>
    -->
    <ul>
        @foreach ($posts as $post )
        <li>
            <a href="{{ route('posts.show',$post)}}">
                {{ $post->title }}
            </a>
        </li>
            
        @endforeach
    </ul>
    {{ $posts->links() }}
@endsection
