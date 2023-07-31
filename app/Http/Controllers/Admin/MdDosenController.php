<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\BaseController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MdDosen\AddMdDosenRequest;
use App\Http\Requests\Admin\MdDosen\EditMdDosenRequest;
use App\Models\Table\MdDosenCourseTable;
use App\Repositories\Table\MdCourse\MdCourseRepositories;
use App\Repositories\Table\MdDosen\MdDosenRepositories;
use App\Repositories\Table\MdDosenCourse\MdDosenCourseRepositories;
use App\Traits\Admin\Authentication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MdDosenController extends BaseController
{
    use Authentication;

    private
        $table,
        $button,
        $buttonBulk,
        $buttonAction,
        $mdCourse;
    public function __construct(
        MdDosenRepositories $table,
        MdCourseRepositories $mdCourse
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
        $this->mdCourse = $mdCourse;
    }

    /**
     * view mddosen form
     */
    public function getIndex(Request $request)
    {
        $limit = $request->query('limit', 10);
        $search = $request->query('q');

        $page_title = "Dosen";
        $result = $this->table->getPaginated($search, $limit);
        $button = $this->button;
        $buttonBulk = $this->buttonBulk;
        $buttonAction = $this->buttonAction;
        return view('admin.page.mddosen.index', compact(
            'page_title',
            'result',
            'limit',
            'button',
            'buttonBulk',
            'buttonAction'
        ));
    }

    /**
     * view mddosen form
     */
    public function getAdd()
    {
        $page_title = "Add Dosen";
        $form = $this->table->model;
        $link = adminMainRoute("add");
        $code = $this->table->generateCode();
        $matkul = $this->mdCourse->getAll();
        return view('admin.page.mddosen.form', compact(
            'page_title',
            'form',
            'link',
            'code',
            'matkul'
        ));
    }

    /**
     * add mddosen method
     */
    public function postAdd(AddMdDosenRequest $request)
    {
        $save = $this->table->model;
        // add params here
        $save->code = $request->code;
        $save->name = $request->name;
        $save->email = $request->email;
        $save->phone = $request->phone;
        $save->password = Hash::make($request->password);
        $save->save();

        return redirect(adminMainRoute(''))
            ->with([
                'message' => 'Successfully add data.',
                'message_type' => 'success'
            ]);
    }

    /**
     * view mddosen form
     */
    public function getEdit($id)
    {
        $page_title = "Edit Dosen";
        $form = $this->table->model->find($id);
        $link = adminMainRoute("edit/$id");
        $matkul = $this->mdCourse->getAll();
        return view('admin.page.mddosen.form', compact(
            'page_title',
            'form',
            'link',
            'matkul'
        ));
    }

    /**
     * edit mddosen method
     */
    public function postEdit(EditMdDosenRequest $request, $id)
    {
        $save = $this->table->model->find($id);
        // add params here
        $save->code = $request->code;
        $save->name = $request->name;
        $save->email = $request->email;
        $save->phone = $request->phone;
        if ($request->password) {
            $save->password = Hash::make($request->password);
        }
        $save->save();

        // delete all course
        $save->course()->delete();
        // save course
        $dataCourse = collect($request->matkul_id)
            ->map(function ($row) {
                return new MdDosenCourseTable([
                    'md_course_id' => $row,
                ]);
            });
        $save->course()->saveMany($dataCourse);

        return redirect(adminMainRoute(''))
            ->with([
                'message' => 'Successfully updated data.',
                'message_type' => 'success'
            ]);
    }

    /**
     * view mddosen form
     */
    public function getDetail($id)
    {
        $page_title = "Detail Dosen";
        $form = $this->table->model->find($id);
        $link = adminMainRoute("");
        return view('admin.page.mddosen.detail', compact(
            'page_title',
            'form',
            'link'
        ));
    }

}
