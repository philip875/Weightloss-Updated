// product-reviews.js

document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const productId = document.getElementById('product-id')?.value;
    const reviewsTab = document.getElementById('reviews-tab');
    const reviewsContainer = document.getElementById('reviews-container');
    const reviewForm = document.getElementById('review-form');
    const ratingStars = document.querySelectorAll('.rating-input');
    const reviewStatsContainer = document.getElementById('review-stats');

    // Functions
    function loadReviews() {
        if (!productId) {
            console.error('Product ID not found');
            return;
        }

        fetch(`/products/${productId}/reviews`)
            .then(response => response.json())
            .then(data => {
                displayReviews(data);
                updateReviewCount(data.length);
            })
            .catch(error => {
                console.error('Error loading reviews:', error);
                if (reviewsContainer) {
                    reviewsContainer.innerHTML = '<p>Error loading reviews. Please try again later.</p>';
                }
            });
    }

    function loadReviewStats() {
        if (!productId) {
            console.error('Product ID not found');
            return;
        }

        fetch(`/products/${productId}/review-stats`)
            .then(response => response.json())
            .then(data => {
                displayReviewStats(data);
            })
            .catch(error => {
                console.error('Error loading review stats:', error);
            });
    }

function displayReviewStats(stats) {
    if (!reviewStatsContainer) return;

    console.log('Review stats data:', stats); // Debug the stats data

    // Ensure all stats values exist with defaults
    const safeStats = {
        average_rating: stats.average_rating || 0,
        total_reviews: stats.total_reviews || 0,
        five_star: stats.five_star || 0,
        four_star: stats.four_star || 0,
        three_star: stats.three_star || 0,
        two_star: stats.two_star || 0,
        one_star: stats.one_star || 0,
        five_star_percent: stats.five_star_percent || 0,
        four_star_percent: stats.four_star_percent || 0,
        three_star_percent: stats.three_star_percent || 0,
        two_star_percent: stats.two_star_percent || 0,
        one_star_percent: stats.one_star_percent || 0
    };

    const avgRating = parseFloat(safeStats.average_rating).toFixed(1);

    let html = `
        <div class="review-summary">
            <div class="average-rating">
                <span class="rating-value">${avgRating}</span>
                <div class="stars">
                    ${generateStars(avgRating)}
                </div>
                <span class="total-reviews">${safeStats.total_reviews} ${safeStats.total_reviews === 1 ? 'review' : 'reviews'}</span>
            </div>
            <div class="rating-bars">
    `;

    // Add rating bars
    for (let i = 5; i >= 1; i--) {
        const count = safeStats[`${i}_star`];
        const percent = safeStats[`${i}_star_percent`];

        // Format percent to 1 decimal place
        const formattedPercent = percent.toFixed(1);

        html += `
            <div class="rating-bar-row">
                <span>${i} star${i === 1 ? '' : 's'}</span>
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: ${percent}%"
                         aria-valuenow="${percent}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <span title="${formattedPercent}%">${count}</span>
            </div>
        `;
    }

    html += `
            </div>
        </div>
    `;

    reviewStatsContainer.innerHTML = html;
}

    function updateReviewCount(count) {
        if (reviewsTab) {
            reviewsTab.innerHTML = `Reviews (${count})`;
        }
        
        // Update the rating count text as well
        const ratingCountElement = document.querySelector('.rating-count');
        if (ratingCountElement) {
            ratingCountElement.textContent = `${count} ${count === 1 ? 'review' : 'reviews'}`;
        }
    }

    function displayReviews(reviews) {
        if (!reviewsContainer) return;

        if (reviews.length === 0) {
            reviewsContainer.innerHTML = '<p>No reviews yet. Be the first to leave a review!</p>';
            return;
        }

        let html = '';

        reviews.forEach(review => {
            const reviewDate = new Date(review.created_at).toLocaleDateString();
            const verifiedBadge = review.is_verified_purchase
                ? '<span class="verified-badge">Verified Purchase</span>'
                : '';

            let imagesHtml = '';
            if (review.files && review.files.length > 0) {
                imagesHtml = '<div class="review-images">';
                review.files.forEach(file => {
                    imagesHtml += `<img src="/storage/${file.path}" alt="Review image" class="img-thumbnail">`;
                });
                imagesHtml += '</div>';
            }

            let adminReplyHtml = '';
            if (review.admin_reply) {
                adminReplyHtml = `
                    <div class="admin-reply">
                        <div class="reply-header">
                            <span class="reply-author">Seller Response</span>
                            <span class="reply-date">${new Date(review.replied_at).toLocaleDateString()}</span>
                        </div>
                        <div class="reply-content">
                            <p>${review.admin_reply}</p>
                        </div>
                    </div>
                `;
            }

            // Only show edit/delete buttons if currentUserId is defined and matches the review user_id
            const isCurrentUserReview = typeof currentUserId !== 'undefined' && currentUserId !== null && review.user_id === currentUserId;

            html += `
                <div class="review-item" data-review-id="${review.id}">
                    <div class="review-header">
                        <div class="review-author-info">
                            <span class="review-author">${review.user?.name || 'Anonymous'}</span>
                            ${verifiedBadge}
                        </div>
                        <span class="review-date">${reviewDate}</span>
                    </div>
                    <div class="review-stars">
                        ${generateStars(review.rating)}
                    </div>
                    <div class="review-title">
                        <h5>${review.title || ''}</h5>
                    </div>
                    <div class="review-content">
                        <p>${review.review}</p>
                    </div>
                    ${imagesHtml}
                    ${adminReplyHtml}
                    ${isCurrentUserReview ? getUserReviewActions(review.id) : ''}
                </div>
            `;
        });

        reviewsContainer.innerHTML = html;

        // Add event listeners for edit/delete buttons
        document.querySelectorAll('.edit-review-btn').forEach(btn => {
            btn.addEventListener('click', handleEditReview);
        });

        document.querySelectorAll('.delete-review-btn').forEach(btn => {
            btn.addEventListener('click', handleDeleteReview);
        });
    }

    function getUserReviewActions(reviewId) {
        return `
            <div class="review-actions">
                <button class="btn btn-sm btn-outline-primary edit-review-btn" data-review-id="${reviewId}">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button class="btn btn-sm btn-outline-danger delete-review-btn" data-review-id="${reviewId}">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        `;
    }

    function generateStars(rating) {
        let starsHtml = '';
        const fullStars = Math.floor(rating);
        const halfStar = rating % 1 >= 0.5;
        const emptyStars = 5 - fullStars - (halfStar ? 1 : 0);

        for (let i = 0; i < fullStars; i++) {
            starsHtml += '<i class="fas fa-star"></i>';
        }

        if (halfStar) {
            starsHtml += '<i class="fas fa-star-half-alt"></i>';
        }

        for (let i = 0; i < emptyStars; i++) {
            starsHtml += '<i class="far fa-star"></i>';
        }

        return starsHtml;
    }

    function handleEditReview(e) {
        const reviewId = e.currentTarget.dataset.reviewId;
        const reviewItem = document.querySelector(`.review-item[data-review-id="${reviewId}"]`);

        if (!reviewItem) return;

        // Get the current review data
        const titleElement = reviewItem.querySelector('.review-title h5');
        const contentElement = reviewItem.querySelector('.review-content p');

        if (!titleElement || !contentElement) {
            console.error('Could not find review title or content elements');
            return;
        }

        const title = titleElement.textContent;
        const content = contentElement.textContent;
        const ratingStars = reviewItem.querySelectorAll('.review-stars i.fas').length;

        // Check if the necessary form elements exist
        const reviewIdInput = document.getElementById('review-id');
        const reviewTitleInput = document.getElementById('review-title');
        const reviewContentInput = document.getElementById('review-content');
        const submitBtn = document.getElementById('submit-review-btn');

        if (!reviewIdInput || !reviewTitleInput || !reviewContentInput || !submitBtn) {
            console.error('Could not find review form elements');
            return;
        }

        // Populate the form
        reviewIdInput.value = reviewId;
        reviewTitleInput.value = title;
        reviewContentInput.value = content;

        // Set the rating stars
        document.querySelectorAll('.rating-input').forEach((star, index) => {
            star.checked = index < ratingStars;
        });

        // Change form button text and action
        submitBtn.textContent = 'Update Review';

        if (reviewForm) {
            reviewForm.action = `/reviews/${reviewId}`;

            // Add method override for PUT request
            let methodInput = document.getElementById('method-override');
            if (!methodInput) {
                methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.id = 'method-override';
                reviewForm.appendChild(methodInput);
            }
            methodInput.value = 'PUT';

            // Scroll to the form
            reviewForm.scrollIntoView({ behavior: 'smooth' });
        }
    }

    function handleDeleteReview(e) {
        if (!confirm('Are you sure you want to delete this review?')) return;

        const reviewId = e.currentTarget.dataset.reviewId;

        const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
        if (!csrfTokenMeta) {
            console.error('CSRF token not found');
            return;
        }

        fetch(`/reviews/${reviewId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfTokenMeta.content,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.message) {
                showAlert('success', data.message);
                loadReviews();
                loadReviewStats();
            }
        })
        .catch(error => {
            console.error('Error deleting review:', error);
            showAlert('danger', 'Error deleting review. Please try again.');
        });
    }

    function showAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show mt-3`;
        alertDiv.role = 'alert';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;

        const container = document.querySelector('.product-tabs');
        if (container) {
            container.insertBefore(alertDiv, container.firstChild);

            // Auto dismiss after 5 seconds
            setTimeout(() => {
                alertDiv.classList.remove('show');
                setTimeout(() => alertDiv.remove(), 150);
            }, 5000);
        }
    }

    function resetForm() {
        if (!reviewForm) return;

        reviewForm.reset();

        const reviewIdInput = document.getElementById('review-id');
        const submitBtn = document.getElementById('submit-review-btn');

        if (reviewIdInput) reviewIdInput.value = '';
        if (submitBtn) {
            submitBtn.textContent = 'Submit Review';
            submitBtn.disabled = false;
            submitBtn.style.pointerEvents = 'auto';
        }

        // Reset submission state
        if (typeof isSubmitting !== 'undefined') {
            isSubmitting = false;
        }

        // Remove method override
        const methodInput = document.getElementById('method-override');
        if (methodInput) methodInput.remove();

        // Reset form action
        if (productId) {
            reviewForm.action = `/products/${productId}/reviews`;
        }

        // Clear image preview
        const imagePreviewContainer = document.getElementById('image-preview');
        if (imagePreviewContainer) {
            imagePreviewContainer.innerHTML = '';
        }

        console.log('Form reset completed');
    }

    // Event listeners
    if (reviewsTab) {
        reviewsTab.addEventListener('click', function() {
            loadReviews();
            loadReviewStats();
        });
    }

    if (reviewForm) {
        let isSubmitting = false; // Flag to prevent double submission
        let formSubmitHandler = null; // Store handler reference
        
        // Remove any existing event listeners first
        if (formSubmitHandler) {
            reviewForm.removeEventListener('submit', formSubmitHandler);
        }
        
        formSubmitHandler = function(e) {
            e.preventDefault();
            e.stopImmediatePropagation(); // Prevent multiple handlers

            // Prevent double submission
            if (isSubmitting) {
                console.log('Already submitting, ignoring...');
                return false;
            }

            const submitBtn = document.getElementById('submit-review-btn');
            const formData = new FormData(this);
            const isUpdate = formData.get('_method') === 'PUT';
            const reviewId = formData.get('review_id');

            if (!productId && !isUpdate) {
                console.error('Product ID not found');
                showAlert('danger', 'Error submitting review: Product ID not found.');
                return false;
            }

            const url = isUpdate ? `/reviews/${reviewId}` : `/products/${productId}/reviews`;

            const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
            if (!csrfTokenMeta) {
                console.error('CSRF token not found');
                showAlert('danger', 'Error submitting review: CSRF token not found.');
                return false;
            }

            // Set submitting state
            isSubmitting = true;
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.style.pointerEvents = 'none';
                submitBtn.textContent = isUpdate ? 'Updating...' : 'Submitting...';
            }

            console.log('Submitting review...');

            fetch(url, {
                method: 'POST', // Browser will handle method override
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': csrfTokenMeta.content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                console.log('Review submission response:', data);
                if (data.message) {
                    showAlert('success', data.message);
                    resetForm();
                    loadReviews();
                    loadReviewStats();
                }
            })
            .catch(error => {
                console.error('Error submitting review:', error);
                showAlert('danger', 'Error submitting review. Please try again.');
            })
            .finally(() => {
                // Reset submitting state after a small delay
                setTimeout(() => {
                    isSubmitting = false;
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.style.pointerEvents = 'auto';
                        submitBtn.textContent = isUpdate ? 'Update Review' : 'Submit Review';
                    }
                    console.log('Submission state reset');
                }, 1000); // 1 second delay to prevent rapid resubmission
            });
            
            return false;
        };
        
        reviewForm.addEventListener('submit', formSubmitHandler);

        // Also add click handler to submit button as extra protection
        const submitBtn = document.getElementById('submit-review-btn');
        if (submitBtn) {
            submitBtn.addEventListener('click', function(e) {
                if (isSubmitting) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    console.log('Button click blocked - already submitting');
                    return false;
                }
            });
        }

        const cancelBtn = document.getElementById('cancel-review-btn');
        if (cancelBtn) {
            cancelBtn.addEventListener('click', function(e) {
                e.preventDefault();
                resetForm();
            });
        }
    }

    // Initialize rating stars functionality
    if (ratingStars.length > 0) {
        ratingStars.forEach(star => {
            star.addEventListener('change', function() {
                const value = this.value;
                ratingStars.forEach(s => {
                    const label = s.nextElementSibling;
                    if (label) {
                        label.classList.toggle('selected', s.value <= value);
                    }
                });
            });
        });
    }

    // Load reviews if we're on the reviews tab initially
    if (window.location.hash === '#reviews') {
        setTimeout(() => {
            const reviewsTabElem = document.getElementById('reviews-tab');
            if (reviewsTabElem) {
                reviewsTabElem.click();
            }
        }, 100);
    }

    // Setup review image preview
    const reviewImageInput = document.getElementById('review-images');
    const imagePreviewContainer = document.getElementById('image-preview');

    if (reviewImageInput && imagePreviewContainer) {
        reviewImageInput.addEventListener('change', function() {
            imagePreviewContainer.innerHTML = '';

            if (this.files.length > 0) {
                const file = this.files[0]; // Only take the first file
                if (!file.type.startsWith('image/')) {
                    alert('Please select only image files.');
                    this.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'img-thumbnail preview-image';
                    imagePreviewContainer.appendChild(img);
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Initialize - Load reviews count from the server
    if (productId) {
        fetch(`/products/${productId}/reviews/count`)
            .then(response => response.json())
            .then(data => {
                updateReviewCount(data.count);
            })
            .catch(error => {
                console.error('Error loading review count:', error);
            });
    }
});
