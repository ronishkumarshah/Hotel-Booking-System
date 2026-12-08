<?php

namespace App\Repositories;

use App\Models\Slider;
use App\Helpers\ImageUploadHelper;
use Illuminate\Http\UploadedFile;

class SliderRepository
{
    public function getAll()
    {
        return Slider::orderBy('sort_order')->get();
    }

    public function create(array $data): Slider
    {
        return Slider::create($data);
    }

    public function update(Slider $slider, array $data): bool
    {
        return $slider->update($data);
    }

    public function delete(Slider $slider): bool
    {
        if ($slider->image) {
            ImageUploadHelper::delete($slider->image);
        }
        return $slider->delete();
    }

    public function uploadImage(UploadedFile $file, ?string $oldPath = null): string
    {
        $filename = 'slider_' . time();
        return ImageUploadHelper::uploadAndReplace($file, 'uploads/sliders', $oldPath, $filename);
    }
}