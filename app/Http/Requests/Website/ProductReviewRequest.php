<?php

namespace App\Http\Requests\Website;
use Illuminate\Foundation\Http\FormRequest;
class ProductReviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization is handled in the controller
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'review' => 'required|string|min:10|max:1000',
            'rating' => 'required|integer|min:1|max:5',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB per image
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Please provide a title for your review.',
            'review.required' => 'Please share your experience with the product.',
            'review.min' => 'Your review should be at least 10 characters long.',
            'rating.required' => 'Please rate the product.',
            'rating.min' => 'Rating must be at least 1 star.',
            'images.*.image' => 'Uploaded files must be images.',
            'images.*.max' => 'Image size should not exceed 2MB.',
        ];
    }
}
