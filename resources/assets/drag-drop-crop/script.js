(function () {
    function getConfig(root) {
        var aspectRatio = parseFloat(root.dataset.aspectRatio || '1');
        var cropWidth = parseInt(root.dataset.cropWidth || '300', 10);
        var cropHeight = parseInt(root.dataset.cropHeight || '300', 10);
        var maxSizeMb = parseInt(root.dataset.maxSizeMb || '5', 10);
        var quality = parseFloat(root.dataset.quality || '0.8');

        return {
            aspectRatio: aspectRatio,
            cropWidth: cropWidth,
            cropHeight: cropHeight,
            maxSizeMb: maxSizeMb,
            quality: quality,
        };
    }

    function init(id, modalId) {
        var root = document.getElementById(id);
        if (!root || root.dataset.ddcInitialized === '1') {
            return;
        }
        root.dataset.ddcInitialized = '1';

        if (typeof Cropper === 'undefined') {
            return;
        }

        var config = getConfig(root);
        var dragDropArea = root.querySelector('[data-ddc="drag-area"]');
        var fileInput = root.querySelector('[data-ddc="file-input"]');
        var uploadContent = root.querySelector('[data-ddc="upload-content"]');
        var previewContainer = root.querySelector('[data-ddc="preview-container"]');
        var imagePreview = root.querySelector('[data-ddc="image-preview"]');
        var cropControls = root.querySelector('[data-ddc="crop-controls"]');
        var finalPreviewContainer = root.querySelector('[data-ddc="final-preview-container"]');
        var finalPreview = root.querySelector('[data-ddc="final-preview"]');
        var croppedImageData = root.querySelector('[data-ddc="cropped-data"]');
        var resetButton = root.querySelector('[data-ddc="reset"]');
        var rotateLeftButton = root.querySelector('[data-ddc="rotate-left"]');
        var rotateRightButton = root.querySelector('[data-ddc="rotate-right"]');
        var cropButton = root.querySelector('[data-ddc="crop"]');
        var changeButton = root.querySelector('[data-ddc="change"]');

        if (!dragDropArea || !fileInput || !uploadContent || !previewContainer || !imagePreview) {
            return;
        }

        var cropper = null;

        function handleDragOver(event) {
            event.preventDefault();
            dragDropArea.classList.add('dragover');
        }

        function handleDragLeave(event) {
            event.preventDefault();
            dragDropArea.classList.remove('dragover');
        }

        function handleDrop(event) {
            event.preventDefault();
            dragDropArea.classList.remove('dragover');

            var files = event.dataTransfer.files;
            if (files.length > 0) {
                handleFile(files[0]);
            }
        }

        function handleFileSelect(event) {
            var file = event.target.files[0];
            if (file) {
                handleFile(file);
            }
        }

        function handleFile(file) {
            if (!file.type || !file.type.startsWith('image/')) {
                alert('Please select an image file.');
                return;
            }

            if (file.size > config.maxSizeMb * 1024 * 1024) {
                alert('File size must be less than ' + config.maxSizeMb + 'MB.');
                return;
            }

            var reader = new FileReader();
            reader.onload = function (event) {
                displayImageForCropping(event.target.result);
            };
            reader.readAsDataURL(file);
        }

        function displayImageForCropping(imageSrc) {
            uploadContent.style.display = 'none';
            previewContainer.style.display = 'block';
            cropControls.style.display = 'block';
            finalPreviewContainer.style.display = 'none';

            imagePreview.src = imageSrc;

            if (cropper) {
                cropper.destroy();
            }

            cropper = new Cropper(imagePreview, {
                aspectRatio: config.aspectRatio,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 0.8,
                restore: false,
                guides: true,
                center: true,
                highlight: false,
                cropBoxMovable: true,
                cropBoxResizable: true,
                toggleDragModeOnDblclick: false,
            });
        }

        function handleCropImage() {
            if (!cropper) {
                return;
            }

            var canvas = cropper.getCroppedCanvas({
                width: config.cropWidth,
                height: config.cropHeight,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });

            canvas.toBlob(function (blob) {
                var url = URL.createObjectURL(blob);
                finalPreview.src = url;

                if (croppedImageData) {
                    croppedImageData.value = canvas.toDataURL('image/jpeg', config.quality);
                }

                previewContainer.style.display = 'none';
                cropControls.style.display = 'none';
                finalPreviewContainer.style.display = 'block';
            }, 'image/jpeg', config.quality);
        }

        function resetUpload() {
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }

            fileInput.value = '';
            if (croppedImageData) {
                croppedImageData.value = '';
            }

            uploadContent.style.display = 'block';
            previewContainer.style.display = 'none';
            cropControls.style.display = 'none';
            finalPreviewContainer.style.display = 'none';
        }

        dragDropArea.addEventListener('click', function () {
            fileInput.click();
        });
        dragDropArea.addEventListener('dragover', handleDragOver);
        dragDropArea.addEventListener('drop', handleDrop);
        dragDropArea.addEventListener('dragleave', handleDragLeave);
        fileInput.addEventListener('change', handleFileSelect);

        if (resetButton) {
            resetButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.reset();
                }
            });
        }
        if (rotateLeftButton) {
            rotateLeftButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.rotate(-90);
                }
            });
        }
        if (rotateRightButton) {
            rotateRightButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.rotate(90);
                }
            });
        }
        if (cropButton) {
            cropButton.addEventListener('click', handleCropImage);
        }
        if (changeButton) {
            changeButton.addEventListener('click', resetUpload);
        }

        if (modalId) {
            var modal = document.getElementById(modalId);
            if (modal) {
                modal.addEventListener('hidden.bs.modal', resetUpload);
            }
        }
    }

    window.DragDropCropUploader = window.DragDropCropUploader || {
        init: init,
    };
})();
