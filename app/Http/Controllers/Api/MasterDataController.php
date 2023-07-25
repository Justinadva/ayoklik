<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\Response;
use App\Repositories\Table\MdClass\MdClassRepositories;
use App\Repositories\Table\MdDosenCourse\MdDosenCourseRepositories;
use App\Traits\Api\Authentication;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    use Authentication;

    private
        $res,
        $dosenCourseRepositoriesm,
        $mdClassRepositories;
    public function __construct(
        Response $res,
        MdDosenCourseRepositories $dosenCourseRepositories,
        MdClassRepositories $mdClassRepositories
    )
    {
        $this->res = $res;
        $this->dosenCourseRepositories = $dosenCourseRepositories;
        $this->mdClassRepositories = $mdClassRepositories;
    }

    /**
     * get data course dosen
     */
    public function getDosenCourse(Request $request)
    {
        // users id
        $usersId = $this->auth()->id;

        $data = $this->dosenCourseRepositories->model->newQuery()
            ->with('course')
            ->where('md_dosen_id', $usersId)
            ->get();

        $data = collect($data)
            ->map(function ($row) {
                $res = (object)[];
                $res->id = $row->course->id;
                $res->code = $row->course->code;
                $res->name = $row->course->name;
                return $res;
            });

        $this->res->data($data);
    }

    /**
     * get data class
     */
    public function getClass(Request $request)
    {
        $data = $this->mdClassRepositories->getAll();

        $data = collect($data)
            ->map(function ($row) {
                $res = (object)[];
                $res->id = $row->id;
                $res->name = $row->name;
                return $res;
            });

        $this->res->data($data);
    }

}
