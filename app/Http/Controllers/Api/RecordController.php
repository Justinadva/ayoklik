<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\Response;
use App\Helpers\Api\Validate;
use App\Helpers\Upload;
use App\Repositories\Table\CmsNotification\CmsNotificationRepositories;
use App\Repositories\Table\CmsUsers\CmsUsersRepositories;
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
        $recordRepositories,
        $cmsNotification,
        $cmsUsers;
    public function __construct(
        Response $res,
        Validate $valid,
        RecordRepositories $recordRepositories,
        CmsNotificationRepositories $cmsNotification,
        CmsUsersRepositories $cmsUsers
    )
    {
        $this->res = $res;
        $this->valid = $valid;
        $this->recordRepositories = $recordRepositories;
        $this->cmsNotification = $cmsNotification;
        $this->cmsUsers = $cmsUsers;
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

        $file = Upload::store('file', 'Record', 'upload');

        $save = $this->recordRepositories->model;
        $save->md_class_id = $request->md_class_id;
        $save->md_dosen_id = $request->md_dosen_id;
        $save->md_course_id = $request->md_course_id;
        $save->file = $file;
        $save->save();

        // list users
        $users = $this->cmsUsers->model->newQuery()
            ->where('cms_privileges_id', 1)->pluck('id')->toArray();
        collect($users)
            ->each(function ($id) use ($save) {
                // new notification
                $saveNotif = $this->cmsNotification->model;
                $saveNotif->cms_users_id = $id;
                $saveNotif->content = "New record Kelas:".$save->mdClass->name." Dosen:".$save->dosen->name." Mata kuliah:".$save->course->name;
                $saveNotif->url = adminRoute("record/detail/$save->id");
                $saveNotif->save();
            });

        $this->res->success('Successfully submit record');
    }

    // your code here

}
