<?php

namespace DragDropCropImageUpload;

use Illuminate\Support\Facades\File;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class DragDropCrop
{
    public function generateUpload(string $inputName, array $options = []): HtmlString
    {
        $id = $options['id'] ?? 'ddc_' . Str::random(8);
        $fileInputName = $options['file_input_name'] ?? $inputName . '_file';

        $labels = array_merge([
            'title' => 'Drag & Drop your image here',
            'browse' => 'or click to browse',
            'supports' => 'Supports: JPG, PNG, GIF (Max 5MB)',
            'cropped_title' => 'Cropped Image:',
            'change' => 'Change Image',
            'reset' => 'Reset',
            'rotate_left' => 'Rotate Left',
            'rotate_right' => 'Rotate Right',
            'crop' => 'Crop Image',
        ], $options['labels'] ?? []);

        $config = [
            'aspect_ratio' => $options['aspect_ratio'] ?? config('drag-drop-crop.aspect_ratio', 1),
            'crop_width' => $options['crop_width'] ?? config('drag-drop-crop.crop_width', 300),
            'crop_height' => $options['crop_height'] ?? config('drag-drop-crop.crop_height', 300),
            'max_size_mb' => $options['max_size_mb'] ?? config('drag-drop-crop.max_size_mb', 5),
            'quality' => $options['quality'] ?? config('drag-drop-crop.quality', 0.8),
        ];

        return new HtmlString(
            view('drag-drop-crop::widget', [
                'id' => $id,
                'inputName' => $inputName,
                'fileInputName' => $fileInputName,
                'labels' => $labels,
                'config' => $config,
                'modalId' => $options['modal_id'] ?? null,
            ])->render()
        );
    }

    public function uploadFromBase64(
        ?string $base64String,
        ?string $directory = null,
        ?string $namePrefix = null,
        ?string $existingPath = null
    ): ?string {
        if (!$base64String) {
            return $existingPath;
        }

        if ($existingPath) {
            $this->deleteIfExists($existingPath);
        }

        $directory = $directory ?: config('drag-drop-crop.upload_directory', 'frontend/auth');
        $directory = trim($directory, '/');
        $folderPath = public_path($directory);

        if (!File::isDirectory($folderPath)) {
            File::makeDirectory($folderPath, 0777, true, true);
        }

        $imageData = $this->extractBase64Data($base64String);
        if ($imageData === null) {
            return $existingPath;
        }

        $extension = $this->detectExtension($base64String) ?: 'jpg';
        $prefix = $namePrefix ? $namePrefix . '_' : '';
        $filename = $prefix . time() . '_' . Str::random(10) . '.' . $extension;
        $relativePath = $directory . '/' . $filename;

        file_put_contents(public_path($relativePath), $imageData);

        return $relativePath;
    }

    protected function extractBase64Data(string $base64String): ?string
    {
        $commaPos = strpos($base64String, ',');
        $data = $commaPos !== false ? substr($base64String, $commaPos + 1) : $base64String;
        $decoded = base64_decode($data);

        return $decoded === false ? null : $decoded;
    }

    protected function detectExtension(string $base64String): ?string
    {
        if (!preg_match('/^data:image\/([a-zA-Z0-9+]+);base64,/', $base64String, $matches)) {
            return null;
        }

        $type = strtolower($matches[1]);
        $map = [
            'jpeg' => 'jpg',
            'jpg' => 'jpg',
            'png' => 'png',
            'gif' => 'gif',
            'webp' => 'webp',
        ];

        return $map[$type] ?? null;
    }

    protected function deleteIfExists(string $path): void
    {
        $fullPath = $this->resolvePublicPath($path);

        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }

    protected function resolvePublicPath(string $path): string
    {
        if (Str::startsWith($path, public_path())) {
            return $path;
        }

        return public_path(ltrim($path, '/'));
    }
}
