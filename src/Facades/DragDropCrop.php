<?php

namespace DragDropCropImageUpload\Facades;

use Illuminate\Support\Facades\Facade;

class DragDropCrop extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'drag-drop-crop';
    }
}
