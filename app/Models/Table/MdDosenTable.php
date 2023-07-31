<?php

namespace App\Models\Table;

use App\Models\Entity\MdDosen;
use App\Models\Entity\MdDosenCourse;
use Illuminate\Database\Eloquent\Model;

class MdDosenTable extends MdDosen
{
    public function course()
    {
        return $this->hasMany(MdDosenCourse::class, 'md_dosen_id', 'id');
    }

    public function courseTable()
    {
        return $this->course()
            ->select('md_course.*')
            ->leftJoin('md_course', 'md_course.id', '=', 'md_dosen_course.md_course_id');
    }
}
