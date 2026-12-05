<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class CreateCourseRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required'],
            'description' => [],
            'slug' => ['required', 'unique:courses,slug'],
        ];
    }

    #[Override]
    public function messages(): array
    {
        return [
            'name.required' => 'name harus diisi',
            'slug.required' => 'slug harus diisi',
            'slug.unique' => 'slug sudah terdaftar di course lain',
        ];
    }
}
