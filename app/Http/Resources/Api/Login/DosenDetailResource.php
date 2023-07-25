<?php

namespace App\Http\Resources\Api\Login;

use Illuminate\Http\Resources\Json\JsonResource;

class DosenDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            "id" => (!empty($this->id)?$this->id:0),
            "code" => (!empty($this->code)?$this->code:""),
            "name" => (!empty($this->name)?$this->name:""),
            "email" => (!empty($this->email)?$this->email:""),
            "phone" => (!empty($this->phone)?$this->phone:""),
        ];
    }
}
