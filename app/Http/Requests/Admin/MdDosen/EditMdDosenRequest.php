<?php

namespace App\Http\Requests\Admin\MdDosen;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class EditMdDosenRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "code" => "required|unique:md_dosen,code",
            "name" => "required",
            "email" => [
                "email" => [
                    "required",
                    "email",
                    Rule::unique('cms_users', 'email')->ignore($this->route()->parameter('one'))
                ],
            ],
            "phone" => "required",
            "password" => [
                "nullable",
                Password::min(6)
                    ->mixedCase()
                    ->numbers()
//                    ->symbols()
                    ->uncompromised(),
            ],
        ];
    }
}
