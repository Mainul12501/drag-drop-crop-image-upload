# Drag Drop Crop Image Upload

Laravel package for drag, drop, and crop image uploads.

## Install (local package)

Add to your main app's `composer.json`:

```json
{
  "repositories": [
    {
      "type": "path",
      "url": "packages/drag-drop-crop-image-upload"
    }
  ],
  "require": {
    "mainul12501/drag-drop-crop-image-upload": "*"
  }
}
```

Run:

```bash
composer update
php artisan vendor:publish --tag=drag-drop-crop-assets
php artisan vendor:publish --tag=drag-drop-crop-config
```

## Usage

Render the widget:

```php
{!! DragDropCrop::generateUpload('profile_image') !!}
```

Handle upload from the cropped base64 string:

```php
$path = DragDropCrop::uploadFromBase64($request->input('profile_image'), 'frontend/auth');
```

## Options

```php
{!! DragDropCrop::generateUpload('profile_image', [
    'aspect_ratio' => 1,
    'crop_width' => 300,
    'crop_height' => 300,
    'max_size_mb' => 5,
    'quality' => 0.8,
    'modal_id' => 'profileModal',
    'labels' => [
        'title' => 'Drag & Drop your image here',
    ],
]) !!}
```
