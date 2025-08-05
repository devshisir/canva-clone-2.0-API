<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLowerthirdRequest extends FormRequest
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
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|nullable|string|max:1000',
            'parent_id' => 'sometimes|uuid',
            'parent_type' => ['sometimes', Rule::in(['brand', 'folder'])],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->has('parent_type') && $this->has('parent_id')) {
                if ($this->parent_type === 'brand') {
                    $exists = \App\Models\Brand::where('id', $this->parent_id)
                        ->where('user_id', auth()->id())
                        ->exists();
                    
                    if (!$exists) {
                        $validator->errors()->add('parent_id', 'The selected brand does not exist or does not belong to you.');
                    }
                } elseif ($this->parent_type === 'folder') {
                    $exists = \App\Models\Folder::where('id', $this->parent_id)
                        ->where('user_id', auth()->id())
                        ->exists();
                    
                    if (!$exists) {
                        $validator->errors()->add('parent_id', 'The selected folder does not exist or does not belong to you.');
                    }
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
            'name.string' => 'Lowerthird name must be a string.',
            'name.max' => 'Lowerthird name cannot exceed 255 characters.',
            'description.string' => 'Description must be a string.',
            'description.max' => 'Description cannot exceed 1000 characters.',
            'parent_id.uuid' => 'Parent ID must be a valid UUID.',
            'parent_type.in' => 'Parent type must be either brand or folder.',
        ];
    }
}