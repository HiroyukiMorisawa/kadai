<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMealRequest;
use App\Http\Resources\MealResource;
use App\Models\Meal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;

class MealController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        //仮のuser_id
        $userId = Auth::id() ?? 1;

        $meals = Meal::where('user_id', $userId)
            ->latest('recorded_date')
            ->latest('id')
            ->paginate(8);

        return MealResource::collection($meals);
    }

    public function store(StoreMealRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('meal_photos', 'public');
        }

        $meal = Meal::create([
            
            //仮のuser_id
            'user_id' => Auth::id() ?? 1,
            'type' => $validated['type'],
            'content' => $validated['content'],
            'photo_path' => $photoPath,
            'recorded_date' => now()->toDateString(),
        ]);

        return response()->json($meal, 201);
    }
}