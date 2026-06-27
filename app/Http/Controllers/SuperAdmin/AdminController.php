<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAdminRequest;
use App\Services\AdminService;
use App\Models\Admin;

class AdminController extends Controller
{

    public function index()
    {
        $admins = Admin::with('user')
            ->latest()
            ->paginate(10);


        return view(
            'super-admin.admins.index',
            compact('admins')
        );
    }



    public function create()
    {
        return view(
            'super-admin.admins.create'
        );
    }



    public function store(
        StoreAdminRequest $request,
        AdminService $service
    )
    {

        $result =
            $service->create(
                $request->validated()
            );


        return redirect()
            ->route('super-admin.admins.index')
            ->with(
                'credentials',
                [
                    'email'=>$result['email'],
                    'password'=>$result['password']
                ]
            );
    }



    public function show(Admin $admin)
    {
        return view(
            'super-admin.admins.show',
            compact('admin')
        );
    }



    public function edit(Admin $admin)
    {
        return view(
            'super-admin.admins.edit',
            compact('admin')
        );
    }



    public function update(
        StoreAdminRequest $request,
        Admin $admin
    )
    {
        //
    }



    public function destroy(Admin $admin)
    {
        //
    }

}