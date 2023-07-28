<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\BaseController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Record\AddRecordRequest;
use App\Http\Requests\Admin\Record\EditRecordRequest;
use App\Repositories\Table\Record\RecordRepositories;
use App\Traits\Admin\Authentication;
use Illuminate\Http\Request;

class RecordController extends BaseController
{
    use Authentication;

    private $table, $button, $buttonBulk, $buttonAction;
    public function __construct(
        RecordRepositories $table
    )
    {
        // set value to private property
        $this->set('table', $table);

        $this->table = $table;
        $this->button = $this->action([
            "isAdd" => false,
            "isEdit" => false,
            "isDelete" => false,
            "isBulkButton" => false,
        ]);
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
     * view record form
     */
    public function getIndex(Request $request)
    {
        $limit = $request->query('limit', 10);
        $search = $request->query('q');

        $page_title = "Record";
        $result = $this->table->getPaginated($search, $limit);
        $button = $this->button;
        $buttonBulk = $this->buttonBulk;
        $buttonAction = $this->buttonAction;
        return view('admin.page.record.index', compact(
            'page_title',
            'result',
            'limit',
            'button',
            'buttonBulk',
            'buttonAction'
        ));
    }

    /**
     * view record form
     */
    public function getAdd()
    {
        $page_title = "Add Record";
        $form = $this->table->model;
        $link = adminMainRoute("add");
        return view('admin.page.record.form', compact(
            'page_title',
            'form',
            'link'
        ));
    }

    /**
     * add record method
     */
    public function postAdd(AddRecordRequest $request)
    {
        $save = $this->table->model;
        // add params here
        $save->save();

        return redirect(adminMainRoute(''))
            ->with([
                'message' => 'Successfully add data.',
                'message_type' => 'success'
            ]);
    }

    /**
     * view record form
     */
    public function getEdit($id)
    {
        $page_title = "Edit Record";
        $form = $this->table->model->find($id);
        $link = adminMainRoute("edit/$id");
        return view('admin.page.record.form', compact(
            'page_title',
            'form',
            'link'
        ));
    }

    /**
     * edit record method
     */
    public function postEdit(EditRecordRequest $request, $id)
    {
        $save = $this->table->model->find($id);
        // add params here
        $save->save();

        return redirect(adminMainRoute(''))
            ->with([
                'message' => 'Successfully updated data.',
                'message_type' => 'success'
            ]);
    }

    /**
     * view record form
     */
    public function getDetail($id)
    {
        $page_title = "Detail Record";
        $form = $this->table->model->find($id);
        $link = adminMainRoute("");
        return view('admin.page.record.detail', compact(
            'page_title',
            'form',
            'link'
        ));
    }

}
