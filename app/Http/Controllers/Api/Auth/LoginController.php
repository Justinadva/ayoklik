<?php

namespace App\Http\Controllers\Api\Auth;

use App\Helpers\Api\Response;
use App\Helpers\Api\Validate;
use App\Http\Resources\Api\Login\DosenDetailResource;
use App\Repositories\Table\MdDosen\MdDosenRepositories;
use App\Traits\Api\Authentication;
use App\Http\Controllers\Controller;
use App\Traits\Api\Token;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    use Authentication, Token;

    private
        $res,
        $mdDosenRepostories;
    public function __construct(
        Response $res,
        Validate $valid,
        MdDosenRepositories $mdDosenRepostories
    )
    {
        $this->res = $res;
        $this->valid = $valid;
        $this->mdDosenRepostories = $mdDosenRepostories;
    }

    /**
     * view Login form
     */
    public function postIndex(Request $request)
    {
        $this->valid->valid([
            "username" => "required|email",
            "password" => "required",
        ]);

        $find = $this->mdDosenRepostories->model->newQuery()
            ->where('email', request('username'))
            ->first();

        // if username is not found
        if (empty($find->id)) $this->res->error('Username is not found.', 400);
        // if password is wrong
        if (!Hash::check(request('password'), $find->password)) $this->res->error('Your password is invalid.', 400);

        // create token jwt
        $token = $this->create([
            "id" => $find->id,
            "code" => $find->code,
            "name" => $find->name,
            "email" => $find->email,
            "phone" => $find->phone,
        ]);

        $this->res->data([
            'user' => new DosenDetailResource($find),
            'token' => $token,
        ]);
    }

    /**
     * Request Logout
     */
    public function getLogout()
    {
        $authorization = request()->header('Authorization');
        if (!$authorization) {
            $this->res->error("Authorization not valid", 400);
        } else {
            $authorization = $this->getToken(request()->header('Authorization'));
            // update token
            $token = $this->update($authorization, [
                "id" => 0,
                "code" => '',
                "name" => '',
                "email" => '',
                "phone" => '',
            ]);

            $this->res->data([
                'token' => $token,
            ]);
        }
    }

}
