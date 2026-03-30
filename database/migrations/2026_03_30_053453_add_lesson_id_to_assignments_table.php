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
    Schema::table('assignments', function (Blueprint $table) {
        $table->unsignedBigInteger('lesson_id')->after('id'); // add column
        $table->foreign('lesson_id')->references('id')->on('lessons')->onDelete('cascade'); // optional FK
    });
}

public function down()
{
    Schema::table('assignments', function (Blueprint $table) {
        $table->dropForeign(['lesson_id']);
        $table->dropColumn('lesson_id');
    });
}
};
