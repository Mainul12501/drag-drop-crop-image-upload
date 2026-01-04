@php
    $assetPath = config('drag-drop-crop.asset_path', 'vendor/drag-drop-crop');
@endphp

<div
    id="{{ $id }}"
    class="ddc-uploader"
    data-aspect-ratio="{{ $config['aspect_ratio'] }}"
    data-crop-width="{{ $config['crop_width'] }}"
    data-crop-height="{{ $config['crop_height'] }}"
    data-max-size-mb="{{ $config['max_size_mb'] }}"
    data-quality="{{ $config['quality'] }}"
>
    <div class="drag-drop-area" data-ddc="drag-area">
        <input type="file" class="file-input-hidden" data-ddc="file-input" name="{{ $fileInputName }}" accept="image/*">
        <div class="upload-content" data-ddc="upload-content">
            <div class="upload-icon">Upload</div>
            <h5>{{ $labels['title'] }}</h5>
            <p class="text-muted">{{ $labels['browse'] }}</p>
            <small class="text-muted">{{ $labels['supports'] }}</small>
        </div>
    </div>

    <div class="preview-container" data-ddc="preview-container" style="display: none;">
        <img data-ddc="image-preview" alt="Preview" style="max-width: 100%;">
    </div>

    <div class="crop-controls mt-3" data-ddc="crop-controls" style="display: none;">
        <div class="d-flex gap-2 justify-content-center">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-ddc="reset">
                {{ $labels['reset'] }}
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm" data-ddc="rotate-left">
                {{ $labels['rotate_left'] }}
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm" data-ddc="rotate-right">
                {{ $labels['rotate_right'] }}
            </button>
            <button type="button" class="btn btn-success btn-sm" data-ddc="crop">
                {{ $labels['crop'] }}
            </button>
        </div>
    </div>

    <div class="text-center mt-3" data-ddc="final-preview-container" style="display: none;">
        <h6>{{ $labels['cropped_title'] }}</h6>
        <img data-ddc="final-preview" class="final-preview" alt="Cropped preview">
        <div class="mt-2">
            <button type="button" class="btn btn-outline-primary btn-sm" data-ddc="change">
                {{ $labels['change'] }}
            </button>
        </div>
    </div>

    <input type="hidden" name="{{ $inputName }}" data-ddc="cropped-data">
</div>

<link rel="stylesheet" href="{{ asset($assetPath . '/drag-drop-crop/style.css') }}">
<link rel="stylesheet" href="{{ asset($assetPath . '/cropper-js/cropper.min.css') }}">
<script src="{{ asset($assetPath . '/cropper-js/cropper.min.js') }}"></script>
<script src="{{ asset($assetPath . '/drag-drop-crop/script.js') }}"></script>
<script>
    if (window.DragDropCropUploader) {
        window.DragDropCropUploader.init(@json($id), @json($modalId));
    }
</script>
