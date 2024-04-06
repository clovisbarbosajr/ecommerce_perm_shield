<?php

namespace App\Services;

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

}
