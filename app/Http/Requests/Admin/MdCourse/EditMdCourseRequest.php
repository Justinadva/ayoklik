<?php

namespace App\Http\Requests\Admin\MdCourse;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EditMdCourseRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "code" => [
                "required",
                Rule::unique('md_course', 'code')->ignore($this->route()->parameter('one'))
            ],
            "name" => "required",
        ];
    }
}
