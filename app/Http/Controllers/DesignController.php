<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDesignRequest;
use App\Http\Requests\UpdateDesignRequest;
use App\Http\Resources\DesignResource;
use App\Models\Design;
use App\Models\Folder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DesignController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Design::with(['lowerthird.parent']);

        // Filter by lowerthird if provided
        if ($request->has('lowerthird_id')) {
            $query->where('lowerthird_id', $request->lowerthird_id);
        }

        // Filter by user ownership through lowerthird relationship
        $query->whereHas('lowerthird.parent', function ($q) {
            $q->where('user_id', auth()->id());
        });

        $designs = $query->latest()->paginate($request->get('per_page', 15));

        return DesignResource::collection($designs);
    }

    /**
     * Display a paginated listing of designs for a specific folder.
     */
    public function paginated(Request $request, string $folderId): AnonymousResourceCollection
    {
        // First, verify the folder belongs to the authenticated user
        $folder = Folder::where('id', $folderId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Get all lowerthird IDs for this folder
        $lowerthirdIds = $folder->lowerthirds()->pluck('id');

        // Get designs that belong to any lowerthird within this folder
        $query = Design::with(['lowerthird.parent'])
            ->whereIn('lowerthird_id', $lowerthirdIds);

        $designs = $query->latest()->paginate($request->get('per_page', 15));

        return DesignResource::collection($designs);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDesignRequest $request): DesignResource
    {
        $design = Design::create($request->validated());

        return new DesignResource($design->load('lowerthird.parent'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Design $design): DesignResource
    {
        $this->authorize('view', $design);

        return new DesignResource($design->load('lowerthird.parent'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDesignRequest $request, Design $design): DesignResource
    {
        $this->authorize('update', $design);

        $design->update($request->validated());

        return new DesignResource($design->load('lowerthird.parent'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Design $design): JsonResponse
    {
        $this->authorize('delete', $design);

        $design->delete();

        return response()->json([
            'message' => 'Design deleted successfully'
        ]);
    }
}