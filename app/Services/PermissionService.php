<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PermissionService
{

    public static function decodePermissionsToSave($permissions_encoded)
    {
        $permissions = json_decode($permissions_encoded);
        $permissions_list = [];

        foreach ($permissions as $permission) {
            $permissions_list[] = $permission->value;
        }

        $json_permissions = json_encode($permissions_list);

        return $json_permissions;
    }

    public static function getAvaliablePermissions()
    {
        return [
            'admin_view', 'admin_create', 'admin_edit', 'admin_delete',

            'samples_view', 'samples_create', 'samples_remove', 'samples_edit',

            'samples_requests_view', 'samples_requests_edit',

            'warranty_view', 'warranty_change_status', 'warranty_issue_certificate', 'warranty_view_certificate'
        ];
    }

    public static function checkHasPermission($permission)
    {
        $loggedUser = Auth::user();
        $freshUser = User::find($loggedUser->id);

        // Verifica se tem permissão
        $userPermissions = json_decode($freshUser->permissions);

        return (in_array($permission, $userPermissions))??false;
    }

}
