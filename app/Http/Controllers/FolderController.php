<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFolderRequest;
use App\Http\Requests\UpdateFolderRequest;
use App\Http\Resources\FolderResource;
use App\Models\Folder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FolderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $folders = Folder::where('user_id', auth()->id())
            ->with('lowerthirds')
            ->latest()
            ->paginate($request->get('per_page', 15));

        return FolderResource::collection($folders);
    }

    /**
     * Display a paginated listing of the resource.
     */
    public function paginated(Request $request): AnonymousResourceCollection
    {
        $folders = Folder::where('user_id', auth()->id())
            ->with('lowerthirds')
            ->latest()
            ->paginate($request->get('per_page', 15));

        return FolderResource::collection($folders);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFolderRequest $request): FolderResource
    {
        $folder = Folder::create([
            'name' => $request->name,
            'description' => $request->description,
            'user_id' => auth()->id(),
        ]);

        return new FolderResource($folder->load('lowerthirds'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Folder $folder): FolderResource
    {
        $this->authorize('view', $folder);

        return new FolderResource($folder->load('lowerthirds'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFolderRequest $request, Folder $folder): FolderResource
    {
        $this->authorize('update', $folder);

        $folder->update($request->validated());

        return new FolderResource($folder->load('lowerthirds'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Folder $folder): JsonResponse
    {
        $this->authorize('delete', $folder);

        $folder->delete();

        return response()->json([
            'message' => 'Folder deleted successfully'
        ]);
    }
}