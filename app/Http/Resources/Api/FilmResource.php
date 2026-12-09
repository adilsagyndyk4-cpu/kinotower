<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FilmResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'duration' => (int) $this->duration,
            'year_of_issue' => (int) $this->year_of_issue,
            'age' => (int) $this->age,
            'link_img' => $this->link_img,
            'link_kinopoisk' => $this->link_kinopoisk,
            'link_video' => $this->link_video,
            'created_at' => $this->created_at?->toISOString(),
            'country' => $this->country->only(['id', 'name']),
            'categories' => $this->categories->map->only(['id', 'name']),
            'ratingAvg' => $this->ratings_avg_ball === null ? null : (float) $this->ratings_avg_ball,
            'reviewCount' => $this->reviews_count,
        ];
    }
}
