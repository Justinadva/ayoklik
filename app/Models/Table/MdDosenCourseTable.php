<?php

namespace App\Models\Table;

use App\Models\Entity\MdCourse;
use App\Models\Entity\MdDosen;
use App\Models\Entity\MdDosenCourse;
use Illuminate\Database\Eloquent\Model;

class MdDosenCourseTable extends MdDosenCourse
{
    // you can add your property model here
    public function dosen()
    {
        return $this->hasOne(MdDosen::class, 'id', 'md_dosen_id');
    }

    public function course()
    {
        return $this->hasOne(MdCourse::class, 'id', 'md_course_id');
    }
}
