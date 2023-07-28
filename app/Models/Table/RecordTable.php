<?php

namespace App\Models\Table;

use App\Models\Entity\MdClass;
use App\Models\Entity\MdCourse;
use App\Models\Entity\MdDosen;
use App\Models\Entity\Record;
use Illuminate\Database\Eloquent\Model;

class RecordTable extends Record
{
    public function mdClass()
    {
        return $this->hasOne(MdClass::class, 'id', 'md_class_id');
    }

    public function dosen()
    {
        return $this->hasOne(MdDosen::class, 'id', 'md_dosen_id');
    }

    public function course()
    {
        return $this->hasOne(MdCourse::class, 'id', 'md_course_id');
    }
}
