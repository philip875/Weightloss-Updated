<?php

namespace App\Http\Requests\Doctor;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Prescriber selects which original items to APPROVE; everything else on the
 * order is refunded.
 *
 * `approved_items` is a flat array of order_item IDs (not product IDs) —
 * order_item is the canonical unit on the basket, and the customer may have
 * added the same product twice with different quantities.
 */
class PartiallyApproveOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) auth('doctor')->id();
    }

    public function rules(): array
    {
        return [
            'approved_items' => ['required', 'array', 'min:1'],
            'approved_items.*' => [
                'integer',
                'exists:order_items,id',
            ],
            'reason' => ['required', 'string', 'min:5', 'max:500'],
            // Optional override of quantities — prescriber may keep item X
            // but reduce its qty (patient added 3 boxes, clinician approves 1).
            'quantities' => ['sometimes', 'array'],
            'quantities.*' => ['integer', 'min:1'],
        ];
    }
}
