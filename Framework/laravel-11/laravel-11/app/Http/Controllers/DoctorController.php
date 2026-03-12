<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DoctorController extends Controller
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

        $doctors = Doctor::paginate($size)
            ->withQueryString();

        return response()->json($doctors);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'doctor_id' => ['string', 'max:15', 'required', 'unique:doctors,doctor_id'],
            'name' => ['string', 'required'],
            'gender' => ['string', 'in:M,F'],
            'phone_number' => ['string', 'required'],
            'address' => ['string', 'required'],
            'email' => ['string', 'required', 'email'],
            'bio' => ['string', 'nullable'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'invalid field',
                'errors' => $validator->errors(),
            ]);
        }

        $validated = $validator->validated();

        Doctor::create([
            'doctor_id' => $validated['doctor_id'],
            'doctor_name' => $validated['name'],
            'doctor_gender' => $validated['gender'],
            'doctor_phone_number' => $validated['phone_number'],
            'doctor_address' => $validated['address'],
            'doctor_email' => $validated['email'],
            'doctor_bio' => $validated['bio'],
        ]);

        return response()->json([
            'message' => 'doctor created',
        ]);
    }

    public function update(Request $request, string $id)
    {
        $doctor = Doctor::where('doctor_id', $id)->first();

        if (!$doctor) {
            return response()->json([
                'message' => 'doctor not found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => ['string', 'required'],
            'gender' => ['string', 'in:M,F'],
            'phone_number' => ['string', 'required'],
            'address' => ['string', 'required'],
            'email' => ['string', 'required', 'email'],
            'bio' => ['string', 'nullable'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'invalid field',
                'errors' => $validator->errors(),
            ]);
        }

        $validated = $validator->validated();

        $doctor->update([
            'doctor_name' => $validated['name'],
            'doctor_gender' => $validated['gender'],
            'doctor_phone_number' => $validated['phone_number'],
            'doctor_address' => $validated['address'],
            'doctor_email' => $validated['email'],
            'doctor_bio' => $validated['bio'],
        ]);

        return response()->json([
            'doctor modified',
        ]);
    }

    public function destroy(string $id)
    {
        $doctor = Doctor::where('doctor_id', $id)->first();

        if (!$doctor) {
            return response()->json([
                'message' => 'doctor not found',
            ], 404);
        }

        if ($doctor->schedules()->exists()) {
            return response()->json([
                'message' => 'doctor cannot deleted',
            ], 422);
        }

        $doctor->delete();

        return response()->json([
            'doctor deleted',
        ]);
    }
}
