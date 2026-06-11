<?php

namespace App\Http\Controllers;

use App\Models\Office;
use Illuminate\Http\Request;

class OfficeController extends Controller
{
    public function index()
    {
        return Office::latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['boolean'],
        ]);

        return Office::create($validated);
    }

    public function show(Office $office)
    {
        return $office;
    }

    public function update(Request $request, Office $office)
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['boolean'],
        ]);

        $office->update($validated);

        return $office->fresh();
    }

    public function destroy(Office $office)
    {
        $office->delete();

        return response()->noContent();
    }
}