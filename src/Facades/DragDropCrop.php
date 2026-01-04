<?php

namespace DragDropCropImageUpload\Facades;

use Illuminate\Support\Facades\Facade;

class DragDropCrop extends Facade
{
    public static function generateUpload(string $inputName, array $options = []): \Illuminate\Support\HtmlString
    {
        return app('drag-drop-crop')->generateUpload($inputName, $options);
    }

    public static function uploadFromBase64(
        ?string $base64String,
        ?string $directory = null,
        ?string $namePrefix = null,
        ?string $existingPath = null
    ): ?string {
        return app('drag-drop-crop')->uploadFromBase64($base64String, $directory, $namePrefix, $existingPath);
    }

    protected static function getFacadeAccessor(): string
    {
        return 'drag-drop-crop';
    }
}
