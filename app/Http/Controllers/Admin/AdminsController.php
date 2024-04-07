<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\PermissionService;
use Illuminate\Support\Facades\Hash;

class AdminsController extends Controller
{
    public function index(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('admin_view');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $data = [
            'admins' => User::where('email', '!=','alison@bckcode.com.br')->get()
        ];

        return view('admin.admins.index', $data);
    }

    public function create(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('admin_create');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $data = [
            'permissions' => json_encode(PermissionService::getAvaliablePermissions())
        ];

        return view('admin.admins.create', $data);
    }

    public function createAction(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('admin_create');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $data = $request->only(['name', 'email']);
        $data['password'] = Hash::make($request->password);
        $data['permissions'] = PermissionService::decodePermissionsToSave($request->permissions);

        $admin = User::create($data);

        if (!$admin) return redirect()->back();

        return redirect()->route('admin.admins.edit', $admin->id);
    }

    public function edit(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('admin_edit');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $admin = User::find($request->admin_id);

        if (!$admin) return redirect()->back()->withErrors('No admin found');

        $data = [
            'admin' => $admin,
            'permissions' => PermissionService::getAvaliablePermissions()
        ];

        return view('admin.admins.edit', $data);
    }

    public function editAction(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('admin_edit');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $data = $request->only(['name', 'email']);

        if ($request->password != null) {
            $data['password'] = Hash::make($request->password);
        }

        $data['permissions'] = PermissionService::decodePermissionsToSave($request->permissions);

        $admin = User::find($request->admin_id);

        if (!$admin) return redirect()->back()->withErrors('No admin found');

        $admin->update($data);

        return redirect()->back()->withSuccess('Administrator edited successfully!');
    }

    public function delete (Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('admin_delete');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        User::find($request->admin_id)->delete();
        return redirect()->back()->withErrors('The administrator has been successfully deleted!');
    }
}
