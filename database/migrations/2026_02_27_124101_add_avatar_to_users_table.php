<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*Siempre que queramos agregar un nuevo campo a una tabla (que tenga registros) de esta manera, tenemos que asegurarnos que el campo tiene que estar establecido como nullable
Esto es debido a que una vez que se añade el valor inicial del campo va a estar a nulo y cuando ejecutemos esta migración, dará un error.
En el metodo down, también tienes que hacer que se droppen todos los campos que hayas agregado en el up, para que si haces un rollback se eliminen y no se queden campos sueltos.
Una vez que has terminado de modificar los métodos y vas a insertar el/los nuevos campos, es tan fácil como volver a ejecutar el siguiente comando:
php artisan migrate*/
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->string('avatar')->nullable()->after('name');
            //con after('columna') puedes hacer que este nuevo campo se sitúe justo después de la columna que desees.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('avatar');

        });
    }
};
