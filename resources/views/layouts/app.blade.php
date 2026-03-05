{{-- Plantilla --}}

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Aarón Fuentes Casanova')</title>
    <!--<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> -->
    {{-- fonteawesome --}}
    {{-- tipografia --}}

    @stack('css') <!-- La etiqueta Stack sirve para cuando queremos llamar a un contenido una vez o más.  -->
</head>

<body>
    <header></header>
    @yield('content') <!-- La etiqueta yield sirve para cuando queremos llamar a un contenido 1 sola vez  -->

    <footer></footer>
</body>

</html>