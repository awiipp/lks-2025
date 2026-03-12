<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->only(['page', 'size']), [
            'page' => ['sometimes', 'integer', 'min:0'],
            'size' => ['sometimes', 'integer', 'min:1'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'invalid field',
                'errors' => $validator->errors(),
            ], 422);
        }

        $size = $request->query('size', 10);

        $schedules = Schedule::with(['poliklinik', 'doctor'])
            ->paginate($size)
            ->through(function ($schedule) {
                return [
                    "scheduleId" => $schedule->schedule_id,
                    "doctorId" => $schedule->doctor->doctor_id,
                    "doctorName" => $schedule->doctor->doctor_name,
                    "poliklinikId" => $schedule->poliklinik->pol_id,
                    "PoliklinikName" => $schedule->poliklinik->pol_name,
                    "scheduleDate" => $schedule->schedule_date,
                    "startTime" => $schedule->schedule_start,
                    "endTime" => $schedule->schedule_end,
                    "createdAt" => $schedule->created_at,
                    "updatedAt" => $schedule->updated_at,
                ];
            })
            ->withQueryString();

        return response()->json($schedules);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'doctor_id' => ['string', 'max:15', 'required', 'exists:doctors,doctor_id'],
            'pol_id' => ['string', 'max:10', 'required', 'exists:poliklinik,pol_id'],
            'date' => ['required', 'date', 'after:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'invalid field',
                'errors' => $validator->errors(),
            ]);
        }

        $validated = $validator->validated();

        $doctorScheduleOverlap = Schedule::where('doctor_id', $validated['doctor_id'])
            ->where('schedule_date', $validated['date'])
            ->where('schedule_start', '<', $validated['end_time'])
            ->where('schedule_end', '>', $validated['start_time'])
            ->exists();

        $poliklinikScheduleOverlap = Schedule::where('pol_id', $validated['pol_id'])
            ->where('schedule_date', $validated['date'])
            ->where('schedule_start', '<', $validated['end_time'])
            ->where('schedule_end', '>', $validated['start_time'])
            ->exists();

        if ($doctorScheduleOverlap || $poliklinikScheduleOverlap) {
            return response()->json([
                'message' => 'schedule cannot created',
            ], 422);
        }

        Schedule::create([
            'doctor_id' => $validated['doctor_id'],
            'pol_id' => $validated['pol_id'],
            'schedule_date' => $validated['date'],
            'schedule_start' => $validated['start_time'],
            'schedule_end' => $validated['end_time'],
        ]);

        return response()->json([
            'message' => 'schedule created',
        ]);
    }

    public function update(Request $request, string $id)
    {
        $schedule = Schedule::where('schedule_id', $id)->first();

        if (!$schedule) {
            return response()->json([
                'message' => 'schedule not found',
            ], 404);
        }

        if ($schedule->schedule_date < Carbon::now()) {
            return response()->json([
                'message' => 'schedule cannot modified',
            ], 422);
        }

        $validator = Validator::make($request->all(), [
            'doctor_id' => ['string', 'max:15', 'required', 'exists:doctors,doctor_id'],
            'pol_id' => ['string', 'max:10', 'required', 'exists:poliklinik,pol_id'],
            'date' => ['required', 'date', 'after:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'invalid field',
                'errors' => $validator->errors(),
            ]);
        }

        $validated = $validator->validated();

        $schedule->update([
            'doctor_id' => $validated['doctor_id'],
            'pol_id' => $validated['pol_id'],
            'schedule_date' => $validated['date'],
            'schedule_start' => $validated['start_time'],
            'schedule_end' => $validated['end_time'],
        ]);

        return response()->json([
            'message' => 'schedule modified',
        ]);
    }

    public function destroy(string $id)
    {
        $schedule = Schedule::where('schedule_id', $id)->first();

        if (!$schedule) {
            return response()->json([
                'message' => 'schedule not found',
            ], 404);
        }

        if ($schedule->schedule_date < Carbon::now()) {
            return response()->json([
                'message' => 'schedule cannot deleted',
            ], 422);
        }

        $schedule->delete();

        return response()->json([
            'message' => 'schedule deleted',
        ]);
    }
}
