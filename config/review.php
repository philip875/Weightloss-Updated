<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Review Settings
    |--------------------------------------------------------------------------
    |
    | This file contains the settings for the product review system.
    |
    */

    // Whether to auto-approve reviews when they are submitted
    // When set to true, reviews will be visible immediately
    // When set to false, reviews require admin approval before being displayed
    'auto_approve' => env('REVIEW_AUTO_APPROVE', true),

    // Maximum number of images allowed per review
    'max_images' => env('REVIEW_MAX_IMAGES', 3),

    // Maximum size of each image in kilobytes (2MB default)
    'max_image_size' => env('REVIEW_MAX_IMAGE_SIZE', 2048),

    // Whether to allow users to update their reviews
    'allow_update' => env('REVIEW_ALLOW_UPDATE', true),

    // Whether to allow users to delete their reviews
    'allow_delete' => env('REVIEW_ALLOW_DELETE', true),

    // Number of days after purchase that a user can leave a review
    'review_window_days' => env('REVIEW_WINDOW_DAYS', 90),

    // Whether to show review statistics (avg rating, distribution)
    'show_stats' => env('REVIEW_SHOW_STATS', true),

    // Whether to show verified purchase badge
    'show_verified_badge' => env('REVIEW_SHOW_VERIFIED_BADGE', true),

    // Minimum length of review text
    'min_review_length' => env('REVIEW_MIN_LENGTH', 10),

    // Maximum length of review text
    'max_review_length' => env('REVIEW_MAX_LENGTH', 1000),

    // Whether to require review title
    'require_title' => env('REVIEW_REQUIRE_TITLE', true),

    // Whether to allow HTML in reviews
    'allow_html' => env('REVIEW_ALLOW_HTML', false),

    // HTML tags to allow if HTML is enabled
    'allowed_html_tags' => env('REVIEW_ALLOWED_HTML_TAGS', '<p><br><strong><em><ul><ol><li>'),

    // Whether to allow admin replies to reviews
    'allow_admin_replies' => env('REVIEW_ALLOW_ADMIN_REPLIES', true),

    // Whether to moderate review updates (require approval for edits)
    'moderate_updates' => env('REVIEW_MODERATE_UPDATES', false),

    // Whether to notify admins of new reviews
    'notify_admin' => env('REVIEW_NOTIFY_ADMIN', true),

    // Admin email for review notifications
    'admin_email' => env('REVIEW_ADMIN_EMAIL', env('MAIL_FROM_ADDRESS')),

    // Whether to notify users when their review is approved
    'notify_user_on_approval' => env('REVIEW_NOTIFY_USER_ON_APPROVAL', true),

    // Whether to show admin reply form in admin panel
    'show_admin_reply_form' => env('REVIEW_SHOW_ADMIN_REPLY_FORM', true),

    // Default sort order for reviews (options: 'newest', 'oldest', 'highest_rating', 'lowest_rating', 'most_helpful')
    'default_sort' => env('REVIEW_DEFAULT_SORT', 'newest'),

    // Allow users to mark reviews as helpful
    'allow_helpful_votes' => env('REVIEW_ALLOW_HELPFUL_VOTES', true),

    // Allow guests to vote for helpful reviews
    'allow_guest_helpful_votes' => env('REVIEW_ALLOW_GUEST_HELPFUL_VOTES', false),

    // Show a "verified owner" badge for reviewers who purchased the product
    'verified_purchase_badge' => env('REVIEW_VERIFIED_PURCHASE_BADGE', true),

    // Method to determine verified purchase status
    // Options: 'order_exists' (any purchase), 'completed_order' (completed orders only)
    'verified_purchase_method' => env('REVIEW_VERIFIED_PURCHASE_METHOD', 'completed_order'),
];
