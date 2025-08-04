<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    // Kosongkan atau hapus isi fungsi ini
}


    /**
     * Reverse the migrations.
     */
    public function down()
{
    Schema::table('tasks', function (Blueprint $table) {
        //
    });
}
};
