<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\BaseController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DosenCourse\AddDosenCourseRequest;
use App\Http\Requests\Admin\DosenCourse\EditDosenCourseRequest;
use App\Repositories\Table\MdClass\MdClassRepositories;
use App\Repositories\Table\MdCourse\MdCourseRepositories;
use App\Repositories\Table\MdDosen\MdDosenRepositories;
use App\Repositories\Table\MdDosenCourse\MdDosenCourseRepositories;
use App\Traits\Admin\Authentication;
use Illuminate\Http\Request;

class DosenCourseController extends BaseController
{
    use Authentication;

    private
        $table,
        $button,
        $buttonBulk,
        $buttonAction,
        $mdCourseRepositories,
        $mdDosenRepositories;
    public function __construct(
        MdDosenCourseRepositories $table,
        MdCourseRepositories $mdCourseRepositories,
        MdDosenRepositories $mdDosenRepositories
    )
    {
        // set value to private property
        $this->set('table', $table);

        $this->table = $table;
        $this->button = $this->action();
        $this->buttonBulk = [
            // ["type" => "type", "name" => "Name Text"],
        ];
        $this->buttonAction = [
            // [
            //     "type" => "primary",
            //     "label" => "Test",
            //     "icon" => "fa fa-pen",
            //      "link" => adminRoute('/'),
            // ],
        ];
        $this->mdCourseRepositories = $mdCourseRepositories;
        $this->mdDosenRepositories = $mdDosenRepositories;
    }

    /**
     * view dosencourse form
     */
    public function getIndex(Request $request)
    {
        $limit = $request->query('limit', 10);
        $search = $request->query('q');

        $page_title = "Dosen Course";
        $result = $this->table->getPaginated($search, $limit);
        $button = $this->button;
        $buttonBulk = $this->buttonBulk;
        $buttonAction = $this->buttonAction;
        return view('admin.page.dosencourse.index', compact(
            'page_title',
            'result',
            'limit',
            'button',
            'buttonBulk',
            'buttonAction'
        ));
    }

    /**
     * view dosencourse form
     */
    public function getAdd()
    {
        $page_title = "Add Dosen Course";
        $form = $this->table->model;
        $link = adminMainRoute("add");
        $course = $this->mdCourseRepositories->getAll();
        $dosen = $this->mdDosenRepositories->getAll();
        return view('admin.page.dosencourse.form', compact(
            'page_title',
            'form',
            'link',
            'course',
            'dosen'
        ));
    }

    /**
     * add dosencourse method
     */
    public function postAdd(AddDosenCourseRequest $request)
    {
        $save = $this->table->model;
        // add params here
        $save->md_dosen_id = $request->dosen;
        $save->md_course_id = $request->course;
        $save->save();

        return redirect(adminMainRoute(''))
            ->with([
                'message' => 'Successfully add data.',
                'message_type' => 'success'
            ]);
    }

    /**
     * view dosencourse form
     */
    public function getEdit($id)
    {
        $page_title = "Edit Dosen Course";
        $form = $this->table->model->find($id);
        $link = adminMainRoute("edit/$id");
        $course = $this->mdCourseRepositories->getAll();
        $dosen = $this->mdDosenRepositories->getAll();
        return view('admin.page.dosencourse.form', compact(
            'page_title',
            'form',
            'link',
            'course',
            'dosen'
        ));
    }

    /**
     * edit dosencourse method
     */
    public function postEdit(EditDosenCourseRequest $request, $id)
    {
        $save = $this->table->model->find($id);
        // add params here
        $save->md_dosen_id = $request->dosen;
        $save->md_course_id = $request->course;
        $save->save();

        return redirect(adminMainRoute(''))
            ->with([
                'message' => 'Successfully updated data.',
                'message_type' => 'success'
            ]);
    }

    /**
     * view dosencourse form
     */
    public function getDetail($id)
    {
        $page_title = "Detail Dosen Course";
        $form = $this->table->model->find($id);
        $link = adminMainRoute("");
        return view('admin.page.dosencourse.detail', compact(
            'page_title',
            'form',
            'link'
        ));
    }

}
