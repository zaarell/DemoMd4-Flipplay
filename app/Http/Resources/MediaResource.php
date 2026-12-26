<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'thumbnail' => $this->thumbnail,
            'genre' => $this->genre,
            'type' => $this->type,
            'year' => $this->year,
            'duration' => $this->duration,
            'quality' => $this->quality,
            'author' => $this->author,
            'pages' => $this->pages,

            'users' => UserResource::collection(
                $this->whenLoaded('users')
            ),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
