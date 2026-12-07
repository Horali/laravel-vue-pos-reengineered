<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Saves uploaded images in public/images/{folder} with a unique name,
 * so two files with the same client name never overwrite each other.
 */
class ImageUpload
{
    public static function store(UploadedFile $file, string $folder): string
    {
        $name = Str::uuid().'.'.$file->extension();
        $file->move(public_path("images/{$folder}"), $name);

        return $name;
    }

    /** Stores the new file and deletes the old one. Returns the old name when no file was sent. */
    public static function replace(?UploadedFile $file, string $folder, ?string $oldName): ?string
    {
        if ($file === null) {
            return $oldName;
        }

        self::delete($folder, $oldName);

        return self::store($file, $folder);
    }

    /**
     * Deletes the file unless another row still uses it. The folder name is also the table name
     * (categories, customers, products, users). Seeded rows can share one file. Call this while the
     * row that gives up the file still holds its name: that row counts once, and any second row
     * (soft-deleted rows included) keeps the file.
     */
    public static function delete(string $folder, ?string $name): void
    {
        if ($name === null || $name === '') {
            return;
        }

        if (DB::table($folder)->where('image_name', $name)->count() > 1) {
            return;
        }

        File::delete(public_path("images/{$folder}/{$name}"));
    }
}
