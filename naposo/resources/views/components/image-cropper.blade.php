<!-- Image Cropper Component -->
<div>
    <!-- File Input -->
    <input type="file" id="{{ $inputId ?? 'photo' }}" name="{{ $name ?? 'photo' }}" accept="image/*"
           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none"
           onchange="initCropper{{ $uniqueId ?? '' }}(event)">
    <p class="text-sm text-gray-500 mt-2">{{ $helpText ?? 'Format: JPG, PNG, WEBP (Max 2MB). Klik untuk mengatur posisi foto.' }}</p>
    
    <!-- Cropper Modal -->
    <div id="cropperModal{{ $uniqueId ?? '' }}" class="hidden fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center p-4" style="z-index: 9999;">
        <div class="bg-white rounded-2xl max-w-3xl w-full p-6 max-h-screen overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-navy">Atur Posisi Foto</h3>
                <button type="button" onclick="closeCropper{{ $uniqueId ?? '' }}()" class="text-gray-500 hover:text-navy">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            
            <!-- Cropper Container -->
            <div class="mb-4 bg-gray-100 rounded-xl overflow-hidden" style="max-height: 400px;">
                <div class="flex items-center justify-center p-4">
                    <img id="cropperImage{{ $uniqueId ?? '' }}" src="" alt="Crop" class="max-w-full" style="max-height: 350px;">
                </div>
            </div>
            
            <!-- Cropper Controls -->
            <div class="bg-gradient-to-r from-blue-50 to-cyan-50 p-5 rounded-xl mb-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-bold text-navy mb-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
                            </svg>
                            Zoom
                        </label>
                        <input type="range" id="zoomSlider{{ $uniqueId ?? '' }}" min="-50" max="200" value="0" 
                               class="w-full h-2 bg-blue-200 rounded-lg appearance-none cursor-pointer"
                               oninput="updateZoom{{ $uniqueId ?? '' }}(this.value)">
                        <div class="flex justify-between text-xs text-gray-600 mt-1">
                            <span>Kecil</span>
                            <span>Besar</span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-navy mb-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M15.55 5.55L11 1v3.07C7.06 4.56 4 7.92 4 12s3.05 7.44 7 7.93v-2.02c-2.84-.48-5-2.94-5-5.91s2.16-5.43 5-5.91V10l4.55-4.45zM19.93 11c-.17-1.39-.72-2.73-1.62-3.89l-1.42 1.42c.54.75.88 1.6 1.02 2.47h2.02zM13 17.9v2.02c1.39-.17 2.74-.71 3.9-1.61l-1.44-1.44c-.75.54-1.59.89-2.46 1.03zm3.89-2.42l1.42 1.41c.9-1.16 1.45-2.5 1.62-3.89h-2.02c-.14.87-.48 1.72-1.02 2.48z"/>
                            </svg>
                            Rotasi
                        </label>
                        <div class="flex gap-2">
                            <button type="button" onclick="rotateCropper{{ $uniqueId ?? '' }}(-90)" 
                                    class="flex-1 bg-white px-4 py-2.5 rounded-lg border-2 border-blue-200 hover:border-blue-bright hover:bg-blue-50 font-semibold text-navy transition-all">
                                ↶ -90°
                            </button>
                            <button type="button" onclick="rotateCropper{{ $uniqueId ?? '' }}(90)" 
                                    class="flex-1 bg-white px-4 py-2.5 rounded-lg border-2 border-blue-200 hover:border-blue-bright hover:bg-blue-50 font-semibold text-navy transition-all">
                                ↷ +90°
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Move Instructions -->
                <div class="bg-white bg-opacity-80 p-3 rounded-lg">
                    <p class="text-xs text-gray-700 flex items-start">
                        <svg class="w-4 h-4 mr-2 flex-shrink-0 text-blue-bright mt-0.5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/>
                        </svg>
                        <span><strong>Tips:</strong> Geser/drag foto untuk mengatur posisi, gunakan zoom untuk memperbesar/kecilkan, dan rotasi untuk memutar foto.</span>
                    </p>
                </div>
            </div>
            
            <!-- Preview -->
            <div class="text-center mb-5">
                <p class="text-sm font-bold text-navy mb-3">Preview Hasil:</p>
                <div class="inline-block">
                    <div class="w-48 h-48 rounded-full overflow-hidden border-4 border-gradient-to-br from-blue-bright to-cyan-bright mx-auto shadow-xl">
                        <img id="previewCropped{{ $uniqueId ?? '' }}" src="" alt="Preview" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="flex gap-3">
                <button type="button" onclick="applyCrop{{ $uniqueId ?? '' }}()" 
                        class="flex-1 bg-gradient-to-r from-blue-bright to-cyan-bright text-white px-6 py-4 rounded-full font-bold hover:shadow-lg transform hover:scale-105 transition-all">
                    ✓ Terapkan
                </button>
                <button type="button" onclick="closeCropper{{ $uniqueId ?? '' }}()" 
                        class="px-6 py-4 border-2 border-gray-300 text-gray-700 rounded-full font-semibold hover:bg-gray-50">
                    Batal
                </button>
            </div>
        </div>
    </div>
    
    <!-- Current Photo Preview -->
    <div id="currentPhotoPreview{{ $uniqueId ?? '' }}" class="mt-4 hidden">
        <p class="text-sm font-semibold text-navy mb-2">Foto yang akan di-upload:</p>
        <div class="inline-block">
            <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-blue-100 shadow-md">
                <img id="finalPreview{{ $uniqueId ?? '' }}" src="" alt="Preview" class="w-full h-full object-cover">
            </div>
        </div>
    </div>
</div>

<!-- Cropper.js CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

<script>
    let cropper{{ $uniqueId ?? '' }} = null;
    let originalFile{{ $uniqueId ?? '' }} = null;

    function initCropper{{ $uniqueId ?? '' }}(event) {
        const file = event.target.files[0];
        if (!file) return;
        
        // Check file size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file maksimal 2MB');
            event.target.value = '';
            return;
        }
        
        originalFile{{ $uniqueId ?? '' }} = file;
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const image = document.getElementById('cropperImage{{ $uniqueId ?? '' }}');
            image.src = e.target.result;
            
            // Show modal
            document.getElementById('cropperModal{{ $uniqueId ?? '' }}').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            
            // Destroy existing cropper
            if (cropper{{ $uniqueId ?? '' }}) {
                cropper{{ $uniqueId ?? '' }}.destroy();
            }
            
            // Initialize cropper with circle preview
            setTimeout(() => {
                cropper{{ $uniqueId ?? '' }} = new Cropper(image, {
                    aspectRatio: 1,
                    viewMode: 2,
                    dragMode: 'move',
                    autoCropArea: 1,
                    restore: false,
                    guides: true,
                    center: true,
                    highlight: true,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                    toggleDragModeOnDblclick: false,
                    minCropBoxWidth: 100,
                    minCropBoxHeight: 100,
                    ready: function() {
                        updatePreview{{ $uniqueId ?? '' }}();
                    },
                    crop: function() {
                        updatePreview{{ $uniqueId ?? '' }}();
                    }
                });
            }, 200);
        };
        
        reader.readAsDataURL(file);
    }

    function updateZoom{{ $uniqueId ?? '' }}(value) {
        if (!cropper{{ $uniqueId ?? '' }}) return;
        const zoom = value / 100;
        cropper{{ $uniqueId ?? '' }}.zoomTo(zoom);
        updatePreview{{ $uniqueId ?? '' }}();
    }

    function rotateCropper{{ $uniqueId ?? '' }}(degree) {
        if (!cropper{{ $uniqueId ?? '' }}) return;
        cropper{{ $uniqueId ?? '' }}.rotate(degree);
        updatePreview{{ $uniqueId ?? '' }}();
    }

    function updatePreview{{ $uniqueId ?? '' }}() {
        if (!cropper{{ $uniqueId ?? '' }}) return;
        
        const canvas = cropper{{ $uniqueId ?? '' }}.getCroppedCanvas({
            width: 400,
            height: 400,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        });
        
        if (canvas) {
            document.getElementById('previewCropped{{ $uniqueId ?? '' }}').src = canvas.toDataURL('image/jpeg', 0.95);
        }
    }

    function applyCrop{{ $uniqueId ?? '' }}() {
        if (!cropper{{ $uniqueId ?? '' }}) return;
        
        const canvas = cropper{{ $uniqueId ?? '' }}.getCroppedCanvas({
            width: 800,
            height: 800,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        });
        
        if (canvas) {
            canvas.toBlob(function(blob) {
                // Create new File
                const croppedFile = new File([blob], originalFile{{ $uniqueId ?? '' }}.name, {
                    type: 'image/jpeg',
                    lastModified: Date.now()
                });
                
                // Update file input
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(croppedFile);
                document.getElementById('{{ $inputId ?? "photo" }}').files = dataTransfer.files;
                
                // Show final preview
                const dataUrl = canvas.toDataURL('image/jpeg', 0.95);
                document.getElementById('finalPreview{{ $uniqueId ?? '' }}').src = dataUrl;
                document.getElementById('currentPhotoPreview{{ $uniqueId ?? '' }}').classList.remove('hidden');
                
                // Close modal
                closeCropper{{ $uniqueId ?? '' }}();
            }, 'image/jpeg', 0.95);
        }
    }

    function closeCropper{{ $uniqueId ?? '' }}() {
        document.getElementById('cropperModal{{ $uniqueId ?? '' }}').classList.add('hidden');
        document.body.style.overflow = '';
        if (cropper{{ $uniqueId ?? '' }}) {
            cropper{{ $uniqueId ?? '' }}.destroy();
            cropper{{ $uniqueId ?? '' }} = null;
        }
        document.getElementById('zoomSlider{{ $uniqueId ?? '' }}').value = 0;
    }
</script>
