<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\Response;
use App\Helpers\Api\Validate;
use App\Repositories\Table\Record\RecordRepositories;
use App\Traits\Api\Authentication;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RecordController extends Controller
{
    use Authentication;

    private
        $res,
        $valid,
        $recordRepositories;
    public function __construct(
        Response $res,
        Validate $valid,
        RecordRepositories $recordRepositories
    )
    {
        $this->res = $res;
        $this->valid = $valid;
        $this->recordRepositories = $recordRepositories;
    }

    /**
     * submit record
     */
    public function postIndex(Request $request)
    {
        $this->valid->valid([
            "md_class_id" => "required|integer",
            "md_dosen_id" => "required|integer",
            "md_course_id" => "required|integer",
            "file" => "required",
        ]);

        $save = $this->recordRepositories->model;
        $save->md_class_id = $request->md_class_id;
        $save->md_dosen_id = $request->md_dosen_id;
        $save->md_course_id = $request->md_course_id;
        $save->file = $request->file;
        $save->save();

        $this->res->success('Successfully submit record');
    }

    // your code here

}
