@extends('layouts.app') <!-- Se llama una plantilla desde la que se van a obtener todas las etiquetas necesarias. --> 

@section('title','Laravel 12 - Aarón') <!-- Se usa una sección para asignar el título a la página (Solo se puede llamar una vez en la página-->
@push('css') <!-- Se usa un push para añadir en este caso css. La principal diferencia es que con esto se le puede llamar varias veces durante el código. -->
    <style>
        body{
            background-color: aliceblue;
        }
    </style>
    
@endpush

@push('css') <!-- Como se puede ver aquí se vuelve a llamar al push para agregar otro estilo más al css.  -->
<style>
    body{
        color: gray;
    }
</style>
    
@endpush
@section('content')
    <div class="max-w-4xl mx-auto px-4">
        <!-- <h1>Bienvenido a la página principal</h1>-->
        <x-alert2 type="danger" class="mb-4"> <!-- Variable $class que se crea en el archivo de alert -->
            <x-slot name="title">
                Título de la alerta!
            </x-slot>
            Contenido de la alerta <!-- Variable $slot  -->
        </x-alert2>
        <p>Hola mundo</p>
        
    </div>
@endsection