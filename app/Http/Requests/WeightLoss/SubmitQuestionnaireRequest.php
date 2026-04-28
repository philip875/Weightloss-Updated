<?php

namespace App\Http\Requests\WeightLoss;

use Illuminate\Foundation\Http\FormRequest;

class SubmitQuestionnaireRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'personal.full_name' => ['required', 'string', 'max:255'],
            'personal.dob' => ['required', 'date', 'before:today'],
            'personal.sex' => ['required', 'in:Male,Female'],
            'personal.phone' => ['required', 'string', 'max:32'],
            'personal.email' => ['required', 'email', 'max:255'],
            'personal.address' => ['required', 'string', 'max:500'],
            'personal.gp_surgery' => ['required', 'string', 'max:255'],

            'height_cm' => ['required', 'numeric', 'min:100', 'max:250'],
            'weight_kg' => ['required', 'numeric', 'min:30', 'max:400'],
            'target_weight_kg' => ['required', 'numeric', 'min:30', 'max:400'],
            'waist_cm' => ['nullable', 'numeric', 'min:40', 'max:250'],

            'sex' => ['required', 'in:Male,Female'],
            'ethnicity' => ['required', 'string', 'max:64'],

            'answers' => ['required', 'array'],
            'answers.*.question_id' => ['required', 'integer', 'exists:consultation_questions,id'],
            'answers.*.question' => ['nullable', 'string'],
            'answers.*.answer' => ['nullable'],

            'medication' => ['nullable', 'array'],
            'medication.product_id' => ['nullable', 'integer'],
            'medication.name' => ['nullable', 'string'],
            'medication.dose' => ['nullable', 'string'],
            'medication.price_pence' => ['nullable', 'integer', 'min:0'],

            'happy_with_selection' => ['nullable', 'string'],
            'comorbidities' => ['nullable', 'array'],
        ];
    }
}
