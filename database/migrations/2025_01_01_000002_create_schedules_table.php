<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
public function up()
{
Schema::create('schedules', function (Blueprint $table) {
$table->id();
$table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
$table->string('day'); // Monday, Tuesday, ...
$table->time('start_time');
$table->time('end_time');
$table->string('teacher')->nullable();
$table->string('subject')->nullable();
$table->timestamps();
});
}


public function down()
{
Schema::dropIfExists('schedules');
}
};