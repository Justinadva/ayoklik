<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\BaseController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MdCourse\AddMdCourseRequest;
use App\Http\Requests\Admin\MdCourse\EditMdCourseRequest;
use App\Repositories\Table\MdCourse\MdCourseRepositories;
use App\Traits\Admin\Authentication;
use Illuminate\Http\Request;

class MdCourseController extends BaseController
{
    use Authentication;

    private $table, $button, $buttonBulk, $buttonAction;
    public function __construct(
        MdCourseRepositories $table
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
    }

    /**
     * view mdcourse form
     */
    public function getIndex(Request $request)
    {
        $limit = $request->query('limit', 10);
        $search = $request->query('q');

        $page_title = "MdCourse";
        $result = $this->table->getPaginated($search, $limit);
        $button = $this->button;
        $buttonBulk = $this->buttonBulk;
        $buttonAction = $this->buttonAction;
        return view('admin.page.mdcourse.index', compact(
            'page_title',
            'result',
            'limit',
            'button',
            'buttonBulk',
            'buttonAction'
        ));
    }

    /**
     * view mdcourse form
     */
    public function getAdd()
    {
        $page_title = "Add Course";
        $form = $this->table->model;
        $link = adminMainRoute("add");
        $code = $this->table->generateCode();
        return view('admin.page.mdcourse.form', compact(
            'page_title',
            'form',
            'link',
            'code'
        ));
    }

    /**
     * add mdcourse method
     */
    public function postAdd(AddMdCourseRequest $request)
    {
        $save = $this->table->model;
        // add params here
        $save->code = $request->code;
        $save->name = $request->name;
        $save->save();

        return redirect(adminMainRoute(''))
            ->with([
                'message' => 'Successfully add data.',
                'message_type' => 'success'
            ]);
    }

    /**
     * view mdcourse form
     */
    public function getEdit($id)
    {
        $page_title = "Edit Course";
        $form = $this->table->model->find($id);
        $link = adminMainRoute("edit/$id");
        return view('admin.page.mdcourse.form', compact(
            'page_title',
            'form',
            'link'
        ));
    }

    /**
     * edit mdcourse method
     */
    public function postEdit(EditMdCourseRequest $request, $id)
    {
        $save = $this->table->model->find($id);
        // add params here
        $save->code = $request->code;
        $save->name = $request->name;
        $save->save();

        return redirect(adminMainRoute(''))
            ->with([
                'message' => 'Successfully updated data.',
                'message_type' => 'success'
            ]);
    }

    /**
     * view mdcourse form
     */
    public function getDetail($id)
    {
        $page_title = "Detail Course";
        $form = $this->table->model->find($id);
        $link = adminMainRoute("");
        return view('admin.page.mdcourse.detail', compact(
            'page_title',
            'form',
            'link'
        ));
    }

}
