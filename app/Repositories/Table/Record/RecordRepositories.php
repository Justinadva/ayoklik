<?php

namespace App\Repositories\Table\Record;

use App\Models\Table\RecordTable;
use App\Repositories\BaseInterface;
use App\Repositories\BaseRepositories;
use App\Repositories\Interfaces\Record\RecordInterface;

class RecordRepositories extends BaseRepositories implements BaseInterface, RecordInterface
{

    public function __construct(RecordTable $model)
    {
        parent::__construct($model);
    }

    public function getAll()
    {
        // TODO: Implement getAll() method.
        return $this->model->newQuery()
            ->select('*')
            ->get();
    }

    public function getPaginated($search = null, $perPage = 15)
    {
        // TODO: Implement getPaginated() method.
        return $this->model->newQuery()
            ->select('record.*')
            ->leftJoin('md_class', 'md_class.id', '=', 'record.md_class_id')
            ->leftJoin('md_dosen', 'md_dosen.id', '=', 'record.md_dosen_id')
            ->leftJoin('md_course', 'md_course.id', '=', 'record.md_course_id')
            ->when($search, function ($q, $search) {
                $q->where('md_class.name', 'LIKE', "%$search%")
                    ->orWhere('md_dosen.code', 'LIKE', "%$search%")
                    ->orWhere('md_dosen.name', 'LIKE', "%$search%")
                    ->orWhere('md_course.code', 'LIKE', "%$search%")
                    ->orWhere('md_course.name', 'LIKE', "%$search%");
            })
            ->paginate($perPage);
    }

    public function getById($id)
    {
        // TODO: Implement getById() method.
        return $this->model->find($id);
    }

    public function findBy($column, $value)
    {
        // TODO: Implement findBy() method.
        return $this->model->where($column, $value)->first();
    }

    public function create($data)
    {
        // TODO: Implement create() method.
    }

    public function update($id, $data)
    {
        // TODO: Implement update() method.
    }

    public function delete($id)
    {
        // TODO: Implement delete() method.
    }

}
