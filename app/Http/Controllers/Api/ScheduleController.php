<?php


namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Schedule;


class ScheduleController extends Controller
{
public function show($id)
{
$schedules = Schedule::where('classroom_id', $id)
->orderBy('start_time')
->get()
->map(function($s){
return [
'day' => $s->day,
'startTime' => substr($s->start_time, 0, 5),
'endTime' => substr($s->end_time, 0, 5),
'teacher' => $s->teacher,
'subject' => $s->subject,
];
});


return response()->json(['schedules' => $schedules]);
}
}