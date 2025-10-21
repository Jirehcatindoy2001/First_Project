<?php


namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Classroom;
use App\Models\Schedule;


class ClassroomSeeder extends Seeder
{
public function run()
{
$c = Classroom::create([
'name' => 'Room 101',
'department' => 'Engineering',
'teacher' => 'Prof. Santos',
'period' => '8:00 - 9:00',
'status' => 'occupied',
'occupied_by' => 'CS101',
]);


Schedule::create([
'classroom_id' => $c->id,
'day' => 'Monday',
'start_time' => '08:00:00',
'end_time' => '10:00:00',
'teacher' => 'Prof. Santos',
'subject' => 'CS101'
]);


Classroom::create([
'name' => 'Room 102',
'department' => 'Engineering',
'teacher' => null,
'period' => null,
'status' => 'available',
]);
}
}