<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminService
{

    public function create(array $data): array
    {

        return DB::transaction(function () use ($data) {


            $temporaryPassword =
                Str::random(10);


            $user = User::create([

                'role_id' => 2,

                'name' =>
                    $data['first_name']
                    .' '.
                    ($data['last_name'] ?? ''),

                'email' =>
                    $data['email'],

                'password' =>
                    Hash::make($temporaryPassword),

                'status' =>
                    $data['status'],

                'must_change_password'=>true,

                'created_by'=>
                    auth()->id()

            ]);



            $admin = Admin::create([

                'user_id'=>$user->id,

                'employee_id'=>
                    'ADM'
                    .date('Y')
                    .$user->id,

                'first_name'=>
                    $data['first_name'],

                'last_name'=>
                    $data['last_name'] ?? null,

                'phone'=>
                    $data['phone'] ?? null,

                'designation'=>
                    $data['designation'] ?? null,

                'status'=>
                    $data['status'],

                'created_by'=>
                    auth()->id()

            ]);



            return [

                'admin'=>$admin,

                'email'=>$user->email,

                'password'=>$temporaryPassword

            ];


        });

    }

}