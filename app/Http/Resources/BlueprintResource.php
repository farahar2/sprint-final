<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlueprintResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'name'             => $this->name,
            'tone_description' => $this->tone_description,
            'max_hashtags'     => $this->max_hashtags,
            'max_characters'   => $this->max_characters,
            'regle_supp'       => $this->regle_supp,
        ];
    }
}