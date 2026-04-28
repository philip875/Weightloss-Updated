<script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize CKEditor  for rich text editor
    ClassicEditor
        .create(document.querySelector('#desc'), {
            toolbar: [
                'heading', '|', 'bold', 'italic', 'underline', '|',
                'bulletedList', 'numberedList', '|', 'link', 'blockQuote', '|',
                'undo', 'redo'
            ],
            removePlugins: ['CKFinderUploadAdapter', 'CKFinder']
        })
        .catch(error => {
            console.error('Error initializing CKEditor:', error);
        });
    // Drag and drop functionality for main image
    const mainImageDrop = document.getElementById('mainImageDrop');
    const mainImageInput = document.getElementById('main_image');

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        mainImageDrop.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        mainImageDrop.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        mainImageDrop.addEventListener(eventName, unhighlight, false);
    });

    function highlight() {
        mainImageDrop.classList.add('border-primary');
    }

    function unhighlight() {
        mainImageDrop.classList.remove('border-primary');
    }

    mainImageDrop.addEventListener('drop', handleMainImageDrop, false);

    function handleMainImageDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;

        if (files.length) {
            mainImageInput.files = files;
            previewMainImage(mainImageInput);
        }
    }

    mainImageDrop.addEventListener('click', function() {
        mainImageInput.click();
    });

    // Drag and drop for gallery images
    const galleryImagesDrop = document.getElementById('galleryImagesDrop');
    const galleryImagesInput = document.getElementById('gallery_images');

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        galleryImagesDrop.addEventListener(eventName, preventDefaults, false);
    });

    ['dragenter', 'dragover'].forEach(eventName => {
        galleryImagesDrop.addEventListener(eventName, function() {
            galleryImagesDrop.classList.add('border-primary');
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        galleryImagesDrop.addEventListener(eventName, function() {
            galleryImagesDrop.classList.remove('border-primary');
        }, false);
    });

    galleryImagesDrop.addEventListener('drop', function(e) {
        const dt = e.dataTransfer;
        const files = dt.files;

        if (files.length) {
            galleryImagesInput.files = files;
            previewGalleryImages(galleryImagesInput);
        }
    }, false);

    galleryImagesDrop.addEventListener('click', function() {
        galleryImagesInput.click();
    });

    // Setup variant image area drop and click events
    setupVariantImageEvents();

    // Add variant button functionality
    const addVariantBtn = document.getElementById('addVariantBtn');
    const variantsContainer = document.getElementById('variants-container');

    addVariantBtn.addEventListener('click', function() {
        const variantTemplate = variantsContainer.querySelector('.variant-row').cloneNode(true);

        // Reset the form field values
        variantTemplate.querySelectorAll('input[type="text"], input[type="number"]').forEach(input => {
            input.value = '';
        });

        // Reset the image preview
        const previewContainer = variantTemplate.querySelector('.variant-image-preview-container');
        if (previewContainer) {
            previewContainer.style.display = 'none';
        }

        // Setup new variant image area
        setupVariantImageArea(variantTemplate.querySelector('.variant-image-area'));

        // Setup remove button
        variantTemplate.querySelector('.remove-variant').addEventListener('click', function() {
            this.closest('.variant-row').remove();
        });

        variantsContainer.appendChild(variantTemplate);
    });

    // Setup initial variant remove button
    document.querySelector('.remove-variant').addEventListener('click', function() {
        if (variantsContainer.querySelectorAll('.variant-row').length > 1) {
            this.closest('.variant-row').remove();
        } else {
            alert('You need at least one variant option');
        }
    });

    // Handle category hierarchy
    const mainCategorySelect = document.getElementById('category_id');
    const subCategorySelect = document.getElementById('sub_category');
    const childCategorySelect = document.getElementById('child_category');

    // Category data from database
    const categories = {
        !!json_encode($categories['allCategories']) !!
    };

    // Populate subcategories when main category changes
    if (mainCategorySelect) {
        mainCategorySelect.addEventListener('change', function() {
            const selectedMainId = this.value;
            populateSubCategories(selectedMainId);
            // Reset child category
            childCategorySelect.innerHTML = '<option value="">Select Child Category</option>';
        });
    }

    // Populate child categories when sub category changes
    if (subCategorySelect) {
        subCategorySelect.addEventListener('change', function() {
            const selectedSubId = this.value;
            populateChildCategories(selectedSubId);
        });
    }

    // Initial population if values are already selected
    if (mainCategorySelect.value) {
        populateSubCategories(mainCategorySelect.value);

        if (subCategorySelect.value) {
            populateChildCategories(subCategorySelect.value);
        }
    }

    // Function to populate subcategories dropdown
    function populateSubCategories(parentId) {
        subCategorySelect.innerHTML = '<option value="">Select Sub Category</option>';

        if (!parentId) return;

        const subCategories = categories.filter(cat => cat.parent_id == parentId);

        subCategories.forEach(cat => {
            const option = document.createElement('option');
            option.value = cat.id;
            option.textContent = cat.name;
            option.selected = cat.id == {
                {
                    old('sub_category', 'null')
                }
            };
            subCategorySelect.appendChild(option);
        });
    }

    // Function to populate child categories dropdown
    function populateChildCategories(parentId) {
        childCategorySelect.innerHTML = '<option value="">Select Child Category</option>';

        if (!parentId) return;

        const childCategories = categories.filter(cat => cat.parent_id == parentId);

        childCategories.forEach(cat => {
            const option = document.createElement('option');
            option.value = cat.id;
            option.textContent = cat.name;
            option.selected = cat.id == {
                {
                    old('child_category', 'null')
                }
            };
            childCategorySelect.appendChild(option);
        });
    }
});

// Setup variant image areas (for drag, drop and click events)
function setupVariantImageEvents() {
    const variantImageAreas = document.querySelectorAll('.variant-image-area');
    variantImageAreas.forEach(area => {
        setupVariantImageArea(area);
    });
}

// Setup individual variant image area
function setupVariantImageArea(area) {
    const variantImageInput = area.querySelector('.variant-image');

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        area.addEventListener(eventName, function(e) {
            e.preventDefault();
            e.stopPropagation();
        }, false);
    });

    ['dragenter', 'dragover'].forEach(eventName => {
        area.addEventListener(eventName, function() {
            area.classList.add('border-primary');
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        area.addEventListener(eventName, function() {
            area.classList.remove('border-primary');
        }, false);
    });

    area.addEventListener('drop', function(e) {
        const dt = e.dataTransfer;
        const files = dt.files;

        if (files.length) {
            variantImageInput.files = files;
            previewVariantImage(variantImageInput);
        }
    }, false);

    area.addEventListener('click', function() {
        variantImageInput.click();
    });
}

// Preview main image before upload
function previewMainImage(input) {
    const previewContainer = document.getElementById('main-image-preview-container');
    const preview = document.getElementById('mainImagePreview');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.style.display = 'block';
        }

        reader.readAsDataURL(input.files[0]);
    } else {
        previewContainer.style.display = 'none';
    }
}

// Preview gallery images before upload
function previewGalleryImages(input) {
    const container = document.getElementById('gallery-preview-container');
    container.innerHTML = '';

    if (input.files && input.files.length > 0) {
        for (let i = 0; i < input.files.length; i++) {
            const reader = new FileReader();

            reader.onload = function(e) {
                const imgContainer = document.createElement('div');
                imgContainer.className = 'gallery-preview';

                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'shadow-sm';

                const removeBtn = document.createElement('div');
                removeBtn.className = 'remove-img';
                removeBtn.innerHTML = '<i class="bx bx-x"></i>';
                removeBtn.onclick = function() {
                    // This is just visual removal, doesn't affect the file input
                    imgContainer.remove();
                }

                imgContainer.appendChild(img);
                imgContainer.appendChild(removeBtn);
                container.appendChild(imgContainer);
            }

            reader.readAsDataURL(input.files[i]);
        }
    }
}

// Preview variant image
function previewVariantImage(input) {
    const variantRow = input.closest('.variant-row');
    const previewContainer = variantRow.querySelector('.variant-image-preview-container');
    const preview = variantRow.querySelector('.variant-image-preview');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.style.display = 'block';
        }

        reader.readAsDataURL(input.files[0]);
    } else {
        previewContainer.style.display = 'none';
    }
}

// Add specification row
function addSpecification() {
    const container = document.getElementById('specifications-container');
    const rowCount = container.querySelectorAll('.specification-row').length;

    const row = document.createElement('div');
    row.className = 'row mb-2 specification-row';
    row.innerHTML = `
            <div class="col-md-5">
                <input type="text" class="form-control rounded-pill" name="specifications[${rowCount}][key]" placeholder="Feature">
            </div>
            <div class="col-md-5">
                <input type="text" class="form-control rounded-pill" name="specifications[${rowCount}][value]" placeholder="Value">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill" onclick="removeSpecification(this)">
                    <i class="bx bx-trash"></i>
                </button>
            </div>
        `;

    container.appendChild(row);
}

// Remove specification row
function removeSpecification(button) {
    const row = button.closest('.specification-row');
    row.remove();

    // Reindex remaining specifications
    const container = document.getElementById('specifications-container');
    const rows = container.querySelectorAll('.specification-row');

    rows.forEach((row, index) => {
        const keyInput = row.querySelector('input[name^="specifications"][name$="[key]"]');
        const valueInput = row.querySelector('input[name^="specifications"][name$="[value]"]');

        keyInput.name = `specifications[${index}][key]`;
        valueInput.name = `specifications[${index}][value]`;
    });
}

// Add instruction row
function addInstruction() {
    const container = document.getElementById('instructions-container');

    const row = document.createElement('div');
    row.className = 'row mb-2 instruction-row';
    row.innerHTML = `
            <div class="col-md-10">
                <input type="text" class="form-control rounded-pill" name="usage_instructions[]" placeholder="Instruction">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill" onclick="removeInstruction(this)">
                    <i class="bx bx-trash"></i>
                </button>
            </div>
        `;

    container.appendChild(row);
}

// Remove instruction row
function removeInstruction(button) {
    const row = button.closest('.instruction-row');
    row.remove();
}
</script>