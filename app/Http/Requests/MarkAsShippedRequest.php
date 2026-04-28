<?php
 


namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MarkAsShippedRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Authorizing through middleware and policies
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'tracking_number' => 'required|string|max:100',
            'shipping_carrier' => 'required|string|max:100',
        ];
    }
}