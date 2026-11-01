<?php

namespace App\Http\Resources;

use App\Http\Resources\V1\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'attendance_date' => $this->attendance_date,
            'status' => $this->status,

            'time_in' => $this->when(
                $request->routeIs('attendances.show'),
                $this->time_in
            ),

            'time_out' => $this->when(
                $request->routeIs('attendances.show'),
                $this->time_out
            ),

            'remarks' => $this->when(
                $request->routeIs('attendances.show'),
                $this->remarks
            ),

            // Include the user only when the relationship is loaded.
            'user' => new UserResource(
                $this->whenLoaded('user')
            ),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
