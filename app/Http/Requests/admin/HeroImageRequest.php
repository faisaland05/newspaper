<?php

namespace App\Http\Requests\admin;

use App\Models\admin\HeroImage;
use Illuminate\Foundation\Http\FormRequest;

class HeroImageRequest extends FormRequest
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
        $id = $this->route('heroimages');
        $tableName = (new HeroImage)->getTable();
        return [        
            'hero_for' => [
                'integer',
            ],
            'hero_image' => [
                'nullable',
                'mimetypes:image/png,image/jpeg,image/webp,image/avif,image',
            ],
            'hero_title' => [
                'required',
                'string',
                'max:250',
            ],
            'hero_subtitle' => [
                'nullable',
                'string',
                'max:250',
            ],
            'hero_description' => [
                'nullable',
                'string',
            ],            
            'hero_link' => [
                'nullable',
                'string',
            ],            
            'sort_order' => [
                'nullable',
            ],           
            'is_main' => [
                'integer',
            ],
        ];
    }
}
