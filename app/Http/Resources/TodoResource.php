<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TodoResource extends JsonResource
{
  public function toArray(Request $request): array
  {
    return [
      'id' => $this->id,
      'title' => $this->title,
      'completed_at' => $this->completed_at,
      'is_completed' => !is_null($this->completed_at),
      'created_at' => $this->created_at,
      'updated_at' => $this->updated_at,
    ];
  }
}
