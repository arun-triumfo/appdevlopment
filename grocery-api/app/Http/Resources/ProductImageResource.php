<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ProductImageResource extends JsonResource
{
    /**
     * Always return a full image_url when image_path exists so the app can load it.
     * Uses the request host when available so cart/product images work when API is called from the app.
     */
    public function toArray(Request $request): array
    {
        $imageUrl = null;
        if ($this->image_path) {
            $path = Storage::disk('public')->url($this->image_path);
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                $imageUrl = $path;
            } else {
                $baseUrl = $request ? rtrim($request->getSchemeAndHttpHost(), '/') : rtrim(config('app.url'), '/');
                $imageUrl = $baseUrl . '/' . ltrim($path, '/');
            }
        }

        return [
            'id' => $this->id,
            'image_path' => $this->image_path,
            'image_url' => $imageUrl,
            'alt_text' => $this->alt_text,
            'sort_order' => $this->sort_order,
            'is_primary' => (bool) $this->is_primary,
        ];
    }
}
