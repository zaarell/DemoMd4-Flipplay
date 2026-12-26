<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    // Get Semua Media dan Search
    public function index()
    {
        $search = request('search');

        $media = Media::with('users')
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->get();

        return MediaResource::collection($media);
    }

    // Get Detail Media
    public function show(Media $medium)
    {
        $medium->load('users');

        return new MediaResource($medium);
    }

    // Tambah Media + Upload Thumbnail
    public function store(StoreMediaRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')
                ->store('thumbnails', 'public');

            $data['thumbnail'] = Storage::url($path);
        }

        $media = Media::create($data);

        return new MediaResource($media);
    }

    // Update Media
    public function update(UpdateMediaRequest $request, Media $medium)
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            if ($medium->thumbnail) {
                $oldPath = str_replace('/storage/', '', $medium->thumbnail);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('thumbnail')
                ->store('thumbnails', 'public');

            $data['thumbnail'] = Storage::url($path);
        }

        $medium->update($data);

        return new MediaResource($medium);
    }

    // Hapus Media
    public function destroy(Media $medium)
    {
        if ($medium->thumbnail) {
            $oldPath = str_replace('/storage/', '', $medium->thumbnail);
            Storage::disk('public')->delete($oldPath);
        }

        $medium->delete();

        return response()->json([
            'message' => 'Media berhasil dihapus'
        ]);
    }
}
