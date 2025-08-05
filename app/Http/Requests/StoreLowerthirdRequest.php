<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLowerthirdRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'parent_id' => 'required|uuid',
            'parent_type' => ['required', Rule::in(['brand', 'folder'])],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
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
            'name.required' => 'Lowerthird name is required.',
            'name.string' => 'Lowerthird name must be a string.',
            'name.max' => 'Lowerthird name cannot exceed 255 characters.',
            'description.string' => 'Description must be a string.',
            'description.max' => 'Description cannot exceed 1000 characters.',
            'parent_id.required' => 'Parent ID is required.',
            'parent_id.uuid' => 'Parent ID must be a valid UUID.',
            'parent_type.required' => 'Parent type is required.',
            'parent_type.in' => 'Parent type must be either brand or folder.',
        ];
    }
}