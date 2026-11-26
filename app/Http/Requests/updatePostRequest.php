<?php

namespace App\Http\Requests;

use App\Enum\UserRole;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class updatePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::ADMIN;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'slug'=>'nullable|string',
            'title'=>'required|string|min:1|max:255',
            'anons'=>'required|string|min:1|max:255',
            'body'=>'required|string|min:1|max:1000',
            'is_published'=>'sometimes|boolean',
            'published_at'=>'nullable|date',
            'image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'remove_image'=>'sometimes|boolean'
        ];
    }

    public function messages(): array
    {
        parent::messages();
        return [
            //
        ];
    }

    public function prepareForValidation()
    {
        $this->merge([
            'is_published' => $this->boolean('is_published'),
            'remove_image' => $this->boolean('remove_image')
        ]);
    }
}
