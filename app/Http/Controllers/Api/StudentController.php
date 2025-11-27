<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttendanceResource;
use App\Http\Resources\StudentResource;
use App\Models\Attendance;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Get student profile
     */
    public function profile(Request $request)
    {
        $student = $request->user();

        // Load the student's class relationship
        $student->load('class');

        return response()->json([
            'success' => true,
            'message' => 'Profile retrieved successfully',
            'data' => new StudentResource($student)
        ]);
    }

    /**
     * Get student attendance history
     */
    public function attendanceHistory(Request $request)
    {
        $student = $request->user();

        $attendances = Attendance::where('student_id', $student->id)
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'message' => 'Attendance history retrieved successfully',
            'data' => AttendanceResource::collection($attendances)
        ]);
    }
}
