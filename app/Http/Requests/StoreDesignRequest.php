<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDesignRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'json_data' => 'required|array',
            'lowerthird_id' => 'required|uuid|exists:lowerthirds,id',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Verify that the lowerthird belongs to the authenticated user
            $lowerthird = \App\Models\Lowerthird::find($this->lowerthird_id);
            if ($lowerthird) {
                $parentUserId = $lowerthird->parent->user_id;
                if ($parentUserId !== auth()->id()) {
                    $validator->errors()->add('lowerthird_id', 'The selected lowerthird does not belong to you.');
                }
            }
        });
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'json_data.required' => 'Design data is required.',
            'json_data.array' => 'Design data must be a valid JSON object.',
            'lowerthird_id.required' => 'Lowerthird ID is required.',
            'lowerthird_id.uuid' => 'Lowerthird ID must be a valid UUID.',
            'lowerthird_id.exists' => 'The selected lowerthird does not exist.',
        ];
    }
}