<?php

namespace App\Http\Controllers;

use App\Models\Office;
use Illuminate\Http\Request;

class StoreOfficeAction
{
    public function execute(
        Request $request
    ): Office {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['boolean'],
        ]);

        return Office::create($validated);
    }
}