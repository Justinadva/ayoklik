<?php

namespace App\Http\Requests\Admin\MdCourse;

use Illuminate\Foundation\Http\FormRequest;

class AddMdCourseRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "code" => "required|unique:md_course,code",
            "name" => "required",
        ];
    }
}
