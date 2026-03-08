<?php

namespace App\Http\Requests\admin;

use App\Models\admin\Company as AdminCompany;
use App\Models\admin\Company;
use Illuminate\Foundation\Http\FormRequest;

class CompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('company');
        // $tableName = (new Company())->getTable();
        return [
            'company_logo' => [
                'nullable',
                'image',
                'mimes:png,jpg,jpeg',
            ],
            'company_name' => [
                'required',
                'string',
                'max:150',
            ],
            'company_short_name' => [
                'nullable',
                'string',
            ],
            'company_slogan' => [
                'nullable',
                'string',
                'max:250',
            ],
            'phone' => [
                'nullable',
                'string',
            ],
            'email' => [
                'nullable',
                'string',
            ],
            'web_url' => [
                'nullable',
                'string',
            ],
            'country' => [
                'nullable',
                'string',
            ],
            'city' => [
                'nullable',
                'string',
            ],
            'address' => [
                'nullable'
            ],
        ];
    }
}
