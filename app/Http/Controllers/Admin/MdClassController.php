<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\BaseController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MdClass\AddMdClassRequest;
use App\Http\Requests\Admin\MdClass\EditMdClassRequest;
use App\Repositories\Table\MdClass\MdClassRepositories;
use App\Traits\Admin\Authentication;
use Illuminate\Http\Request;

class MdClassController extends BaseController
{
    use Authentication;

    private $table, $button, $buttonBulk, $buttonAction;
    public function __construct(
        MdClassRepositories $table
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
     * view mdclass form
     */
    public function getIndex(Request $request)
    {
        $limit = $request->query('limit', 10);
        $search = $request->query('q');

        $page_title = "Class";
        $result = $this->table->getPaginated($search, $limit);
        $button = $this->button;
        $buttonBulk = $this->buttonBulk;
        $buttonAction = $this->buttonAction;
        return view('admin.page.mdclass.index', compact(
            'page_title',
            'result',
            'limit',
            'button',
            'buttonBulk',
            'buttonAction'
        ));
    }

    /**
     * view mdclass form
     */
    public function getAdd()
    {
        $page_title = "Add Class";
        $form = $this->table->model;
        $link = adminMainRoute("add");
        return view('admin.page.mdclass.form', compact(
            'page_title',
            'form',
            'link'
        ));
    }

    /**
     * add mdclass method
     */
    public function postAdd(AddMdClassRequest $request)
    {
        $save = $this->table->model;
        // add params here
        $save->name = $request->name;
        $save->save();

        return redirect(adminMainRoute(''))
            ->with([
                'message' => 'Successfully add data.',
                'message_type' => 'success'
            ]);
    }

    /**
     * view mdclass form
     */
    public function getEdit($id)
    {
        $page_title = "Edit Class";
        $form = $this->table->model->find($id);
        $link = adminMainRoute("edit/$id");
        return view('admin.page.mdclass.form', compact(
            'page_title',
            'form',
            'link'
        ));
    }

    /**
     * edit mdclass method
     */
    public function postEdit(EditMdClassRequest $request, $id)
    {
        $save = $this->table->model->find($id);
        // add params here
        $save->name = $request->name;
        $save->save();

        return redirect(adminMainRoute(''))
            ->with([
                'message' => 'Successfully updated data.',
                'message_type' => 'success'
            ]);
    }

    /**
     * view mdclass form
     */
    public function getDetail($id)
    {
        $page_title = "Detail Class";
        $form = $this->table->model->find($id);
        $link = adminMainRoute("");
        return view('admin.page.mdclass.detail', compact(
            'page_title',
            'form',
            'link'
        ));
    }

}
