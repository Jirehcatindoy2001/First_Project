<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
public function up()
{
Schema::create('classrooms', function (Blueprint $table) {
$table->id();
$table->string('name');
$table->string('department')->nullable();
$table->string('teacher')->nullable();
$table->string('period')->nullable();
$table->string('status')->default('available'); // 'available' or 'occupied'
$table->string('occupied_by')->nullable();
$table->timestamps();
});
}


public function down()
{
Schema::dropIfExists('classrooms');
}
};