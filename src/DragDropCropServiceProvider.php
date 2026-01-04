<?php

namespace DragDropCropImageUpload;

use Illuminate\Support\ServiceProvider;

class DragDropCropServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/drag-drop-crop.php', 'drag-drop-crop');

        $this->app->singleton('drag-drop-crop', function () {
            return new DragDropCrop();
        });
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'drag-drop-crop');

        $this->publishes([
            __DIR__ . '/../config/drag-drop-crop.php' => config_path('drag-drop-crop.php'),
        ], 'drag-drop-crop-config');

        $this->publishes([
            __DIR__ . '/../resources/assets' => public_path('vendor/drag-drop-crop'),
        ], 'drag-drop-crop-assets');
    }
}
