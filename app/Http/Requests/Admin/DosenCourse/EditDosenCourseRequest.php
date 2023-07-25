<?php

namespace App\Http\Requests\Admin\DosenCourse;

use Illuminate\Foundation\Http\FormRequest;

class EditDosenCourseRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "dosen" => "required",
            "course" => "required",
        ];
    }
}
