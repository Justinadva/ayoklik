<?php

namespace App\Http\Requests\Admin\MdClass;

use Illuminate\Foundation\Http\FormRequest;

class EditMdClassRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "name" => "required",
        ];
    }
}
