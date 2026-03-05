<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Models\Post;

//Ficheor que va a contener todas las rutas accesibles del proyecto.


Route::get('/', HomeController::class);
/*
Route::get('/posts', [PostController::class, 'index'])
->name('/posts.index');
Route::get("/posts/create", [PostController::class, "create"])
->name('posts.create');
Route::post("/posts", [PostController::class,"store"])
->name('posts.store');
Route::get("/posts/{post}", [PostController::class, 'show'])
->name('posts.show');
Route::get("/posts/{post}/edit", [PostController::class,'edit'])
->name('posts.edit');
Route::put("/posts/{post}",[PostController::class,'update'])
->name('posts.update');
Route::delete("/posts/{post}",[PostController::class, 'destroy'])
->name('posts.destroy'); */

Route::resource('posts',PostController::class);

/*
Route::get("/posts/{post}/{category?}", function ($post, $category = null) {
    if ($category) {
        return "Aquí se mostrará el post $post de la categoría $category";

    } else {
        return "Aquí se mostrará el post $post";

    }
});*/

/*
Route::get("/posts/{post}/{category}", function ($post, $category) {
    return "Aquí se mostrará el post $post de la categoría $category";
});*/

Route::get('prueba', function () {

    /*
        $post = new Post; //Creamos un nuevo post
        $post->title = 'Título de prueba 1'; //Se asigna un título
        $post->content = 'Contenido de prueba 1'; //Se asigna un contenido
        $post->categoria = 'Categoria DE PrUEba 1'; //Se asigna una categoría
        $post->published_at = date('Y-m-d H:i:s');
        $post->is_active = true;
        $post->save(); //Se guarda el post en la base de datos.
        return $post;
    */  

    $post = Post::find(1);
    dd($post->is_active);




    //Crear nuevo registro

    /*Como estos datos la mayoría de las veces van a provenir de un formulario, lo suyo es formatear los campos para que 
    por ejemplo esté todo en minúsculas, hacer trim para eliminar espacios innecesarios... Para eso sirven los conmutadores que van
    a estar en el modelo Post.
    */
    /* 
        $post = new Post; //Creamos un nuevo post
        $post->title = 'Título de PRUEBA 5'; //Se asigna un título
        $post->content = 'Contenido de prueba 5'; //Se asigna un contenido
        $post->categoria = 'Categoria DE PrUEba 5'; //Se asigna una categoría
        $post->save(); //Se guarda el post en la base de datos.
        return $post;
    */




    //Actualizar un registro
    /* 
    $post = Post::find(1); //Encuentra el post con el id 1
    $post = Post::where('title', 'Título de prueba 1')->first(); //Obtiene el primer post en el que el título sea 'Título de prueba 1'
    $post -> categoria = 'Desarrollo web'; //Cambia la categoría del post encontrado a Desarrollo web
    $post->save();

    return $post; */

    //return $post;   
    //Obtener todos los posts
    /*
    $posts = Post::all();
    return $posts;
    */
    //Obtener varios posts que cumplan una condición
    /*
    $posts = Post::where('id','>=','2')
    ->get();
    return $posts;
    */

    /*   Listar todos los posts que cumplan unas condiciones en orden descendente. Se obtienen un máximo de 2 por el take()
        $posts = Post::orderBy('id','desc')
            ->select('id','title','categoria') //Si queremos obtener campos específicos
            ->take(2) //Si queremos obtener un número determinado de campos.
            ->get(); //Obtiene todos los resultados
        return $posts; */

    /*     Eliminar un post
        $post = Post::find(1);
        if(!$post){
            return "No existe el post";
        }
        $post->delete(); //Error que no corta ejecución. (Es de una extensión que no detecta el método pero que realmente si existe.)
        return "Eliminado correctamente"; */
});


