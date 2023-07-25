<?php

namespace App\Repositories\Table\MdDosenCourse;

use App\Models\Table\MdDosenCourseTable;
use App\Repositories\BaseInterface;
use App\Repositories\BaseRepositories;
use App\Repositories\Interfaces\MdDosenCourse\MdDosenCourseInterface;

class MdDosenCourseRepositories extends BaseRepositories implements BaseInterface, MdDosenCourseInterface
{

    public function __construct(MdDosenCourseTable $model)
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
            ->select('*')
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
