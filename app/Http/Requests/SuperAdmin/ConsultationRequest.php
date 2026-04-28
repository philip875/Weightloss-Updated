<?php

namespace App\Http\Requests\SuperAdmin;

use Illuminate\Foundation\Http\FormRequest;

class ConsultationRequest extends FormRequest
{ 
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        $rules = [
            'question' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_required' => 'boolean',
            'type' => 'required|in:text,textarea,select,radio,checkbox,number,date',
            'step' => 'required', 
            'is_active' => 'boolean',
        ];
    
        if (in_array($this->type, ['select', 'radio', 'checkbox'])) {
            $rules['options'] = 'required|array|min:2';
            $rules['options.*'] = 'required|string|max:255';
        }
    
        return $rules;
    }
}