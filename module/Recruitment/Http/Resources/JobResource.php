<?php

namespace Module\Recruitment\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \Module\Recruitment\Models\Job */
class JobResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'status'      => $this->status,
            'name'        => $this->name,
            'short_desc'  => $this->short_desc,
            'description' => $this->description,
        ];
    }
}
