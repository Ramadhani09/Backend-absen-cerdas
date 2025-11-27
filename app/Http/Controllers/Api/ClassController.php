<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClassResource;
use App\Http\Resources\StudentResource;
use App\Models\Classes;
use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    /**
     * Get all classes
     */
    public function index()
    {
        $classes = Classes::all();

        return response()->json([
            'success' => true,
            'message' => 'Classes retrieved successfully',
            'data' => ClassResource::collection($classes)
        ]);
    }

    /**
     * Get students in a specific class
     */
    public function students($id)
    {
        $class = Classes::with('students')->find($id);

        if (!$class) {
            return response()->json([
                'success' => false,
                'message' => 'Class not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Students retrieved successfully',
            'data' => StudentResource::collection($class->students)
        ]);
    }

    /**
     * Get attendance report for a specific class
     */
    public function attendanceReport($id, Request $request)
    {
        $class = Classes::find($id);

        if (!$class) {
            return response()->json([
                'success' => false,
                'message' => 'Class not found'
            ], 404);
        }

        // Get date parameter or use today's date
        $date = $request->get('date', now()->toDateString());

        // Get all students in the class
        $students = Student::where('class_id', $id)->get();

        // Get attendance records for the date
        $attendanceRecords = Attendance::where('date', $date)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        // Prepare attendance report
        $report = [];
        foreach ($students as $student) {
            $attendance = $attendanceRecords->get($student->id);

            $report[] = [
                'student_id' => $student->id,
                'nis' => $student->nis,
                'name' => $student->name,
                'status' => $attendance ? $attendance->status : 'Tidak Hadir',
                'time' => $attendance ? $attendance->time : null,
            ];
        }

        return response()->json([
            'success' => true,
            'message' => 'Attendance report retrieved successfully',
            'data' => [
                'class' => new ClassResource($class),
                'date' => $date,
                'report' => $report
            ]
        ]);
    }
}
