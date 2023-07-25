<?php

namespace App\Http\Requests\Admin\MdDosen;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class AddMdDosenRequest extends FormRequest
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
            "email" => "required|email|unique:md_dosen,email",
            "phone" => "required",
            "password" => [
                "required",
                Password::min(6)
                    ->mixedCase()
                    ->numbers()
//                    ->symbols()
                    ->uncompromised(),
            ],
        ];
    }
}
