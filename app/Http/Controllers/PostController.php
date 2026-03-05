<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Mail\PostCreatedMail;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PostController extends Controller
{
    //Página principal de posts.
    public function index(){
        $posts = Post::orderBy('id','desc')->paginate(10);
        return view("posts.index",compact("posts"));
    }
    //Función que se va a ejecutar a la hora de querer crear un post. (Te va a mandar al formulario para crearlo.)
    public function create(){
        return view("posts.create");
    }
    //Función para almacenar los datos de un nuevo post en la base de datos.
    public function store(StorePostRequest $request){
/*         $request->validate([
            'title' => 'required|min:5|max:255',
            'slug' => ['required','min:5','max:255','unique:posts'],
            'category'=>'required',
            'content' => 'required'
        ]);  */
        $post = Post::create($request->all());

        Mail::to('prueba@prueba.com')->send(new PostCreatedMail($post));
        return redirect()->route('posts.index');
    }
    //Función que te va a llevar a los detalles de un post al darle click.
    public function show(Post $post){
        //compact('post'); Genera el siguiente array: ['post' => $post]
        return view("posts.show", compact("post"));
    }
    //Función que se va a ejecutar al dar click a editar un post.
    public function edit(Post $post){
        return view('posts.edit',compact('post'));
    }
    //Función que se va a ejecutar a la hora de actualizar un post.
    public function update(Request $request, Post $post){
        $request->validate([
            'title' => 'required|min:5|max:255',
            'slug' => ['required','min:5','max:255',"unique:posts,slug{$post->id}"], //La última parte que se ha añadido es para verificar que el slug no se repite con ningún otro post exceptuando sobre el que estás haciendo la edicicón.
            'category'=>'required',
            'content' => 'required'
        ]); 
        $post ->update($request->all());
        return redirect()->route("posts.show",$post);
    }
    //Función que se va a ejecutar cuando quieras eliminar un post.
    public function destroy(Post $post){
        $post->delete();
        return redirect()->route("posts.index");
    }
    
}
