<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use Illuminate\Http\JsonResponse;

class PropertyController extends Controller
{
    /**
     * Search properties based on various criteria
     */
    public function search(Request $request): JsonResponse
    {
        $query = Property::query();

        // Name search (partial match)
        if ($request->filled('name')) {
            $query->where('name', 'LIKE', '%' . $request->input('name') . '%');
        }

        // Exact matches
        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', $request->input('bedrooms'));
        }

        if ($request->filled('bathrooms')) {
            $query->where('bathrooms', $request->input('bathrooms'));
        }

        if ($request->filled('storeys')) {
            $query->where('storeys', $request->input('storeys'));
        }

        if ($request->filled('garages')) {
            $query->where('garages', $request->input('garages'));
        }

        // Price range search
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->input('price_min'));
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->input('price_max'));
        }

        $properties = $query->get();

        return response()->json([
            'success' => true,
            'data' => $properties,
            'count' => $properties->count()
        ]);
    }
}
