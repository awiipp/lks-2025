<?php

namespace App\Http\Controllers;

use App\Models\Poliklinik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PoliklinikController extends Controller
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
            ]);
        }

        $size = $request->query('size', 10);

        $poliklinik = Poliklinik::paginate($size)
            ->withQueryString();

        return response()->json($poliklinik);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pol_id' => ['required', 'string', 'max:10', 'unique:poliklinik,pol_id'],
            'pol_name' => ['required', 'string'],
            'pol_description' => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'invalid field',
                'errors' => $validator->errors(),
            ], 422);
        }

        Poliklinik::create($validator->validated());

        return response()->json([
            'message' => 'poliklinik is created',
        ]);
    }

    public function update(Request $request, string $id)
    {
        $poliklinik = Poliklinik::where('pol_id', $id)->first();

        if (!$poliklinik) {
            return response()->json([
                'message' => 'poliklinik not found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'pol_name' => ['required', 'string'],
            'pol_description' => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'invalid field',
                'errors' => $validator->errors(),
            ], 422);
        }

        $poliklinik->update($validator->validated());

        return response()->json([
            'message' => 'poliklinik modified',
        ]);
    }

    public function destroy(string $id)
    {
        $poliklinik = Poliklinik::where('pol_id', $id)->first();

        if (!$poliklinik) {
            return response()->json([
                'message' => 'poliklinik not found',
            ], 404);
        }

        if ($poliklinik->schedules()->exists()) {
            return response()->json([
                'message' => 'poliklinik cannot deleted',
            ], 422);
        }

        $poliklinik->delete();

        return response()->json([
            'message' => 'poliklinik deleted',
        ]);
    }
}
