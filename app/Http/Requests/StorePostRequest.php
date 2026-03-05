<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

//Clase para validar los datos que se envían al crear un nuevo post, en este caso se valida el título, el slug, la categoría y el contenido del post.
//Esta clase se ha creado con el siguiente comando: php artisan make:request StorePostRequest.

class StorePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request. En este caso se deja en true para que todos los usuarios puedan crear un nuevo post, pero se podría cambiar a false para que solo los usuarios autenticados puedan crear un nuevo post.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|min:5|max:255',
            'slug' => ['required','min:5','max:255','unique:posts'],
            'category'=>'required',
            'content' => 'required'
        ];
    }
    //Para mostrar mensajes de error personalizados.
/*     public function messages(): array{
        return [
            'title.required' => 'The title field is required. (edited)',
            'slug.required' => 'The slug field is required. (edited)',
            'category.required' => 'The category field is required. (edited)',
            'title.required' => 'The :attribute field is required. (edited)', //Para que el nombre que se ha definido en attributes aparezca en este mensaje.

    
        ];
    } */
   //Para cambiar el nombre del atributo que sale en el mensaje de error.
   /*
   public function attributes(){
    return[
        'title' => 'name'
    ];
   }*/
}
