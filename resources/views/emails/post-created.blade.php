
{{-- Clase con el cotenido que se va a querer envíar por correo a otros usuarios.
Esta clase se ha creado con el siguiente comando: php artisan make:mail PostCreated 
Si quieres poder editar el componente x-mail::message,x-mail::panel o x-mail::button entre otras, puedes hacerlo al generarlas con el siguiente comando: php artisan vendor:publish --tag=laravel-mail 
Estos ficheros se encuentran en la carpeta resources/views/vendor/mail. Se encuentran divididos tanto en html como en texto. En mi caso solo he tocado el html.
--}}
<x-mail::message>
# Correo por aprobar
<x-mail::panel>
Se ha creado un nuevo post que necesita ser activado.
</x-mail::panel>

<x-mail::button :url="route('posts.show',$post)"
    color="success">
Click aquí para aprobar
</x-mail::button>
</x-mail::message>

