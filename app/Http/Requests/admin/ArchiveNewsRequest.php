<?php

namespace App\Http\Requests\admin;

use Illuminate\Foundation\Http\FormRequest;

class ArchiveNewsRequest extends FormRequest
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
            'news_id' => 'required|integer',
            'news_date' => 'required|date',
            'news_type' => 'required|integer',
            'category' => 'required|integer',
            'division' => 'required|integer',
            'district' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'is_featured' => 'nullable',
        ];
    }
}
