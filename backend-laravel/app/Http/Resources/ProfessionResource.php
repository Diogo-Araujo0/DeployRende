<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfessionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'description' => 'Select your professional area to proceed:', // Pode ser alterado para vir de config
            'professions' => $this->collection ?? [$this->resource],
        ];
    }
}
