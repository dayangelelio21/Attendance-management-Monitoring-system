<?php

namespace App\Http\Resources\V1;

use App\Http\Resources\AttendanceResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'is_manager' => $this->is_manager,

            // Include attendance records only when requested.
            'attendances' => AttendanceResource::collection(
                $this->whenLoaded('attendances')
            ),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
