<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLowerthirdRequest;
use App\Http\Requests\UpdateLowerthirdRequest;
use App\Http\Resources\LowerthirdResource;
use App\Models\Lowerthird;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LowerthirdController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Lowerthird::with(['parent', 'designs']);

        // Filter by parent type if provided
        if ($request->has('parent_type')) {
            $query->where('parent_type', $request->parent_type);
        }

        // Filter by parent id if provided
        if ($request->has('parent_id')) {
            $query->where('parent_id', $request->parent_id);
        }

        // Filter by user ownership through parent relationship
        $query->whereHas('parent', function ($q) {
            $q->where('user_id', auth()->id());
        });

        $lowerthirds = $query->latest()->paginate($request->get('per_page', 15));

        return LowerthirdResource::collection($lowerthirds);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLowerthirdRequest $request): LowerthirdResource
    {
        $lowerthird = Lowerthird::create($request->validated());

        return new LowerthirdResource($lowerthird->load(['parent', 'designs']));
    }

    /**
     * Display the specified resource.
     */
    public function show(Lowerthird $lowerthird): LowerthirdResource
    {
        $this->authorize('view', $lowerthird);

        return new LowerthirdResource($lowerthird->load(['parent', 'designs']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLowerthirdRequest $request, Lowerthird $lowerthird): LowerthirdResource
    {
        $this->authorize('update', $lowerthird);

        $lowerthird->update($request->validated());

        return new LowerthirdResource($lowerthird->load(['parent', 'designs']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lowerthird $lowerthird): JsonResponse
    {
        $this->authorize('delete', $lowerthird);

        $lowerthird->delete();

        return response()->json([
            'message' => 'Lowerthird deleted successfully'
        ]);
    }
}