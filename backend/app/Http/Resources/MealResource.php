<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MealResource extends JsonResource
{
    public function toArray(Request $request): array
    {

        // photo_pathがDBに記録されており、かつファイルが実際に存在するかをチェック
        $photoExists = $this->photo_path && Storage::disk('public')->exists($this->photo_path);
        
        return [
            'id' => $this->id,
            'type' => $this->type,
            'content' => $this->content,
            'photo_url' => $photoExists
                ? url(Storage::url($this->photo_path))
                : url(Storage::url('notimage.png')), 
            'recorded_date' => $this->recorded_date,
        ];
    }
}