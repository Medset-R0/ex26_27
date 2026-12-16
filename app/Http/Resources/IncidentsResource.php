<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IncidentsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'identificador' => $this->id,
            'titol' => $this->title,
            'descripcio' => $this->descripcio,
            'estat' => $this->estat,
            'prioritat' => $this->prioritat,
            'user' => $this->when($this->user, $this->user->name . ' ' . $this->user->lastname ),
        
            $this->mergeWhen($this->posted == 'yes', [
                'categoria' => new CategoryResource($this->whenLoaded('category')),
                'usuari' => new UserResource($this->whenLoaded('user')),
            ]),
        ];
    }
}
