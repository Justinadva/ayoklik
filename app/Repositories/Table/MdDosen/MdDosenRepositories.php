<?php

namespace App\Repositories\Table\MdDosen;

use App\Models\Table\MdDosenTable;
use App\Repositories\BaseInterface;
use App\Repositories\BaseRepositories;
use App\Repositories\Interfaces\MdDosen\MdDosenInterface;

class MdDosenRepositories extends BaseRepositories implements BaseInterface, MdDosenInterface
{

    public function __construct(MdDosenTable $model)
    {
        parent::__construct($model);
    }

    public function getAll()
    {
        // TODO: Implement getAll() method.
        return $this->model->newQuery()
            ->select('*')
            ->orderBy('name')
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

    public function generateCode()
    {
        $code = date('ymdh');
        $find = $this->model->newQuery()
            ->selectRaw(
                "*,
                CAST(REPLACE(code, 'DOSEN$code', '') AS UNSIGNED) AS ordering"
            )
            ->where('md_dosen.code', 'LIKE', '%'.$code.'%')
            ->orderBy('ordering', 'DESC')
            ->first();

        if (!empty($find->id)) {
            $number = substr($find->code, strlen("DOSEN$code"));
            $code = "DOSEN$code".sprintf('%02d',$number + 1);
        } else {
            $code = "DOSEN$code".sprintf('%02d',1);
        }
        return $code;
    }

}
