<?php

namespace App\Http\Requests\admin;

use App\Models\admin\Category;
use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('category');
        $tableName = (new Category)->getTable();

        return [
            'gender_id' => [
                'nullable'
            ],
            'category_id' => [
                'nullable'
            ],
            'category_name' => [
                'required',
                'string',
                'max:150',
            ],
            'slug' => [
                'required',
                'string',
                "unique:$tableName,slug,$id,id",
            ],
            'category_image' => [
                'nullable',              
                'mimetypes:image/png,image/jpeg,image/webp,image/avif,image',
            ],
            'sort_order' => [
                'nullable'
            ],
        ];
    }
}