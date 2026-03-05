<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
php artisan migrate añade los cambios que se hayan hecho a la base de datos
php artisan migrate:rollback hace un rollback de los últimos cambios que se han hecho a la base de datos. (Si lo haces varias veces, harás rollback de cambios anteriores)
php artisan migrate:refresh ejecuta todos los métodos down de las clases. Una vez que ha hecho eso, vuelve a ejecutar los métodos up para que todos pertenezcan al mismo lote de cambios.
php artisan migrate:fresh Elimina todas las tablas que haya en la base de datos. (Esto puede servir para reiniciar ids)
Sin embargo, si has creado tablas manualmente en la base de datos. Fresh hará que pierdas todas esas tablas y solo volverá a crear las que están en estos fichero, perdiendo todos los datos de las tablas creadas manualmente.
De todas formas, hay que tener cuidado a la hora de ejecutar estos comandos, debido a que se borrarán todos los datos que estaban anteriormente en las tablas.

Si quieres editar una tabla y añadirle un campo, al  hacer cualquiera de los comandos de refresh o fresh, perderás los datos que haya.
Para que esto no pase se debe ejecutar el comando de la siguiente manera:
php artisan make:migration add_CAMPO_to_TABLA_table
Es decir, si quisiéramos añadir el campo avatar a la tabla users, deberíamos ejecutarlo de la siguiente manera:
php artisan make:migration add_avatar_to_users_table.
Se creara un nuevo archivo en el que en vez de tener el método up como Schema::create lo tendrá como Schema::table
Esto significa que no va a crear la tabla, si no que la va a modificar.
*/ 

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText("content");
            $table->string("category");
            $table->timestamp("published_at")->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
