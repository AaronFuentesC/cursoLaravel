<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Post extends Model
{
    use HasFactory; //Atributo que indica si Post va a usar o usa Factory para la creación de datos de prueba.

    /*Si no le pasamos este parametro. Eloquent va a determinar que el nombre de la tabla es el nombre de la clase en minúsculas y en plural.
        Post -> posts
        Por lo tanto Eloquent supone que el nombre de la tabla a la que quiere acceder la clase Post es 'posts'
        Esto lo hace en inglés, por lo tanto si escribes una clase como Lapiz Eloquent lo convertirá a lapizs.
    */
    protected $table = 'posts';

    /*Esta función sirve para que Laravel trate los campos de la forma que queremos. Las fechas por defecto las trata como strings (a excepción de created_at
    y updated_at. Por lo tanto, todos los campos de tipo fecha, tendrían que ponerse en este método, en el que se especificará el modo en el que se van a tratar
    los datos de aquí en adelante.)
    */
    protected function casts():array{
        return [
            'published_at' => 'datetime',
            'is_active' => 'boolean',
        ];

    }
    //Que campos queremos que se inserten en la base de datos utilizando la asignación masiva.
    protected $fillable =[
        'title',
        'slug',
        'content',
        'category'
    ];
    //Valores que se van a evitar que se inserten en la base de datos. Que se utilice uno u otro depende de si tienes más campos que ignorar o menos.
    protected $guarded = [
        'is_active'
    ];

    //Método que permite almacenar el título en minúscula en la base de datos y que se visualice con la primera en mayúscula cuando se accede a él en la página.
    protected function title(): Attribute
    {
        return Attribute::make( //Este es el mutador porque muta el objeto antes de insertarlo en la base de datos.
            set: function ($valor) { //Función que va a recibir un valor que se va a querer validar (En este caso título.)
                return strtolower($valor); //Devuelve el campo title en minúscula.
            },
            get: function ($valor) { //Este método se va a ejecutar cuando recuperes el campo de la base de datos. Este es el accesor porque cambia la forma en la que se ve el campo al acceder a él.
                return ucfirst($valor);  //Convierte a mayúscula la primera letra del campo que se le haya dicho. No modifica, solo pone la mayúscula cuando lo muestra.
            }
        );
    }
        //Método que permite almacenar la categoría en minúscula en la base de datos y que se visualice con la primera en mayúscula cuando se accede a ella en la página.
    protected function category(): Attribute
    {
        return Attribute::make( //Este es el mutador porque muta el objeto antes de insertarlo en la base de datos.
            set: function ($valor) { //Función que va a recibir un valor que se va a querer validar (En este caso categoria.)
                return strtolower($valor); //Devuelve el campo categoria en minúscula.
            },
            get: function ($valor) { //Este método se va a ejecutar cuando recuperes el campo de la base de datos. Este es el accesor porque cambia la forma en la que se ve el campo al acceder a él.
                return ucfirst($valor);  //Convierte a mayúscula la primera letra del campo que se le haya dicho. No modifica, solo pone la mayúscula cuando lo muestra.
            }
        );
    }
    //Método que permite indicar que es lo que se va a mostrar en la url a la hora de acceder a un post.
    //En este caso un slug es un string sin espacios (tiene guiones) para mejorar el SEO de la página y que las URL sean más legibles.
    public function getRouteKeyName(){
        return 'slug';
    }

}
