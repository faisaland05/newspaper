<?php

namespace App\Http\Requests\admin;

use App\Models\admin\News;
use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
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
        $id = $this->route('news');
        $tableName = (new News)->getTable();

        return [
            'news_date' => 'required|date',
            'news_type' => 'required|integer',
            'category' => 'required|integer',
            'sub_category_id' => 'nullable|integer',
            'division' => 'nullable|integer',
            'district' => 'nullable|integer',
            'reporter_id' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'slug' => "required|string|max:255|unique:$tableName,slug,$id,id",
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string|max:255',
            'banar' => 'nullable|in:1,2', // 1=Large Banner, 2=Small Banner
            'scheduled_at' => 'nullable|date',
        ];
    }
}
