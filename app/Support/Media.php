<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class Media
{
    /**
     * Move an uploaded image into the public uploads directory and return the
     * web-relative path (e.g. uploads/cms/my-image-abc123.jpg).
     */
    public static function store(UploadedFile $file, string $folder = 'cms'): string
    {
        $folder = trim($folder, '/');
        $directory = public_path('uploads/'.$folder);

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $name = $base.'-'.Str::lower(Str::random(8)).'.'.$extension;

        $file->move($directory, $name);

        return 'uploads/'.$folder.'/'.$name;
    }
}
