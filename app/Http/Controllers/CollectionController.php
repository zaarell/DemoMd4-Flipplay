<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Media;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    //GetUserColection
    public function index(User $user)
    {
        $user->load('mediaCollection');

        return new UserResource($user);
    }

    // PostAttachMedia/PostAttachMediaDuplikat
    public function attach(User $user, Media $medium)
    {
        if ($user->mediaCollection()->where('media_id', $medium->id)->exists()) {
            return response()->json([
                'message' => 'Media sudah ada di koleksi pengguna'
            ], 409);
        }

        $user->mediaCollection()->attach($medium->id);

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi'
        ], 201);
    }

    // DeleteDetachMedia
    public function detach(User $user, Media $medium)
    {
        $user->mediaCollection()->detach($medium->id);

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi'
        ]);
    }
}
