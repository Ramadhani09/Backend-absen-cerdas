<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AttendanceController extends Controller
{
    /**
     * Process attendance using face recognition
     */
    public function processAttendance(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Get the authenticated student
        $student = $request->user();

        // Here we would implement the actual face recognition logic
        // For now, we'll simulate the process
        $faceRecognized = $this->simulateFaceRecognition($request->file('image'));

        if (!$faceRecognized) {
            return response()->json([
                'success' => false,
                'message' => 'Face not recognized. Please try again.'
            ], 401);
        }

        // Check if student already has attendance for today
        $today = now()->toDateString();
        $existingAttendance = Attendance::where('student_id', $student->id)
            ->where('date', $today)
            ->first();

        if ($existingAttendance) {
            return response()->json([
                'success' => false,
                'message' => 'Attendance already recorded for today.'
            ], 409);
        }

        // Create attendance record
        $attendance = Attendance::create([
            'student_id' => $student->id,
            'date' => $today,
            'time' => now()->toTimeString(),
            'status' => 'Hadir', // Default to present, could be modified based on time
            'device_info' => $request->ip(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Attendance recorded successfully',
            'data' => new AttendanceResource($attendance)
        ]);
    }

    /**
     * Simulate face recognition process
     * In a real application, this would use a face recognition library
     */
    private function simulateFaceRecognition($image)
    {
        // This is where you would implement actual face recognition
        // For simulation purposes, we'll randomly return true/false
        // In a real implementation, you would:
        // 1. Extract face features from the uploaded image
        // 2. Compare with stored face templates
        // 3. Return true if match is found above threshold

        // Simulate 90% success rate
        return rand(1, 100) <= 90;
    }
}
