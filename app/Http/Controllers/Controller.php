<?php

namespace App\Http\Controllers;

use App\Models\ServerLink;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Http;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function adminLogin(Request $request)
    {
        $email = $request->input("email");
        $password = $request->input("password");

        $user = User::where('email', $email)->first();

        if (!$user || !password_verify($password, $user->password)) {
            return back()->withInput()->with('error', 'Incorrect login or password');
        }

        Auth::attempt($request->only('email', 'password'), $request->has('remember'));
        return redirect()->to('/')->with('success', 'Login to the account is complete');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->to('/')->with('success', 'Log out success');
    }

    public function index(Request $request)
    {
        if(Auth::user()){
            $list = ServerLink::getList();
            return view("index", ["list" => $list]);
        }else{
            return view("index", ["list" => []]);
        }
    }

    public function createServerLink(Request $request)
    {
        $link = $request->input("link");
        $createdId = ServerLink::createByLink($link);
        return json_encode(["id" => $createdId]);
    }

    public function deleteServerLink(Request $request)
    {
        $id = $request->input("id");
        ServerLink::deleteById($id);
        return json_encode([]);
    }
}
