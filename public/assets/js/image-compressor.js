/**
 * Image Compression Utility
 * Optimizes images before upload to reduce file size and upload time
 */

/**
 * Compress and resize image file
 * @param {File} file - Original image file
 * @param {Object} options - Compression options
 * @returns {Promise<File>} - Compressed image file
 */
async function compressImage(file, options = {}) {
    const {
        maxWidth = 1920,
        maxHeight = 1920,
        quality = 0.8,
        maxSizeMB = 2
    } = options;

    return new Promise((resolve, reject) => {
        // Check if file is an image
        if (!file.type.startsWith('image/')) {
            resolve(file);
            return;
        }

        const reader = new FileReader();

        reader.onload = (e) => {
            const img = new Image();

            img.onload = () => {
                // Calculate new dimensions
                let width = img.width;
                let height = img.height;

                if (width > maxWidth || height > maxHeight) {
                    const ratio = Math.min(maxWidth / width, maxHeight / height);
                    width = Math.floor(width * ratio);
                    height = Math.floor(height * ratio);
                }

                // Create canvas
                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;

                const ctx = canvas.getContext('2d');

                // Enable image smoothing for better quality
                ctx.imageSmoothingEnabled = true;
                ctx.imageSmoothingQuality = 'high';

                // Draw image on canvas
                ctx.drawImage(img, 0, 0, width, height);

                // Convert to blob
                canvas.toBlob(
                    (blob) => {
                        if (!blob) {
                            reject(new Error('Failed to compress image'));
                            return;
                        }

                        // Check if compressed size is acceptable
                        const compressedSizeMB = blob.size / (1024 * 1024);

                        if (compressedSizeMB > maxSizeMB) {
                            // Try again with lower quality
                            canvas.toBlob(
                                (blob2) => {
                                    const compressedFile = new File(
                                        [blob2],
                                        file.name,
                                        { type: 'image/jpeg' }
                                    );
                                    resolve(compressedFile);
                                },
                                'image/jpeg',
                                0.6
                            );
                        } else {
                            // Create new file from blob
                            const compressedFile = new File(
                                [blob],
                                file.name,
                                { type: 'image/jpeg' }
                            );

                            console.log(`Compressed: ${file.name}`);
                            console.log(`Original size: ${(file.size / 1024).toFixed(2)} KB`);
                            console.log(`Compressed size: ${(blob.size / 1024).toFixed(2)} KB`);
                            console.log(`Reduction: ${((1 - blob.size / file.size) * 100).toFixed(2)}%`);

                            resolve(compressedFile);
                        }
                    },
                    'image/jpeg',
                    quality
                );
            };

            img.onerror = () => {
                reject(new Error('Failed to load image'));
            };

            img.src = e.target.result;
        };

        reader.onerror = () => {
            reject(new Error('Failed to read file'));
        };

        reader.readAsDataURL(file);
    });
}
/**
 * Compress multiple images
 * @param {FileList|Array} files - Array of image files
 * @param {Object} options - Compression options
 * @param {Function} progressCallback - Progress callback function
 * @returns {Promise<Array>} - Array of compressed files
 */
async function compressImages(files, options = {}, progressCallback = null) {
    const compressedFiles = [];
    const totalFiles = files.length;

    for (let i = 0; i < totalFiles; i++) {
        try {
            const compressedFile = await compressImage(files[i], options);
            compressedFiles.push(compressedFile);

            if (progressCallback) {
                progressCallback({
                    current: i + 1,
                    total: totalFiles,
                    percentage: Math.round(((i + 1) / totalFiles) * 100),
                    fileName: files[i].name
                });
            }
        } catch (error) {
            console.error(`Failed to compress ${files[i].name}:`, error);
            // Use original file if compression fails
            compressedFiles.push(files[i]);
        }
    }

    return compressedFiles;
}

/**
 * Get optimal quality based on file size
 * @param {number} fileSizeBytes - File size in bytes
 * @returns {number} - Quality value (0.1 - 1.0)
 */
function getOptimalQuality(fileSizeBytes) {
    const sizeMB = fileSizeBytes / (1024 * 1024);

    if (sizeMB > 5) return 0.6;
    if (sizeMB > 3) return 0.7;
    if (sizeMB > 1) return 0.8;
    return 0.85;
}

/**
 * Quick compression for camera captures
 * @param {Blob} blob - Image blob from camera
 * @param {string} fileName - File name
 * @returns {Promise<File>} - Compressed file
 */
async function compressCameraCapture(blob, fileName) {
    const file = new File([blob], fileName, { type: blob.type });

    return compressImage(file, {
        maxWidth: 1280,
        maxHeight: 1280,
        quality: 0.75,
        maxSizeMB: 1.5
    });
}

