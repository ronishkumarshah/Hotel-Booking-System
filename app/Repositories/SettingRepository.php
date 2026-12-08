<?php

namespace App\Repositories;

use App\Models\Setting;
use App\Helpers\ImageUploadHelper;
use Illuminate\Http\UploadedFile;

class SettingRepository
{
    public function get(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }

    public function set(string $key, $value): void
    {
        Setting::set($key, $value);
    }

    public function updateSettings(array $data): void
    {
        foreach ($data as $key => $value) {
            $this->set($key, $value);
        }
    }

    public function uploadImage(UploadedFile $file, string $key, string $directory): void
    {
        $filename = $key . '_' . time();
        $path = ImageUploadHelper::uploadAndReplace(
            $file,
            $directory,
            $this->get($key),
            $filename
        );
        $this->set($key, $path);
    }
}