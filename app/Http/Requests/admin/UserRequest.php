<?php

namespace App\Http\Requests\admin;

use Illuminate\Foundation\Auth\User;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('user');
        $password = $this->isMethod('put') ? 'nullable' : 'required';
        $tableName = (new User)->getTable();
        
        return [
            'profile' => [
                'nullable',
                'image',
                'max:500',
                'mimes:png,jpg,jpeg,webp,avif',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                "unique:$tableName,email,$id,id",
            ],
            'phone' => [
                'nullable',
                'string',
                'max:50',
            ],
            'admin_role' => [
                'nullable',
                'string',
                'max:12',
            ],
            'user_type' => [
                'nullable',
                'string',
                'max:12',
            ],
            'password' => [
                $password,
                'string',
                'min:8',
                'max:12',
            ],
        ];
    }
}