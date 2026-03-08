<?php

namespace App\Http\Requests\admin;

use Illuminate\Foundation\Http\FormRequest;

class AdvertisementRequest extends FormRequest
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
            'ad_section' => 'required|integer',
            'ad_start' => 'required|date',
            'ad_end' => 'required|date', 
            'ad_type' => 'nullable|integer',
            'category' => 'nullable|integer', 
            'title' => 'nullable|string',
            'sub_title' => 'nullable|string', 
            'file_name' => 'nullable|mimes:jpg,jpeg,png,webp,mp4,webm,ogg|max:51200',
            'ad_link' => 'nullable|string',
            'order' => 'nullable|integer', 

            'uploaded_file_name' => 'nullable|string',
            'uploaded_file_type' => 'nullable|string',

        ];
    }
}
