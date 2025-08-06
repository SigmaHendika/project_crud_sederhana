<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\User; 

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function assignRoleToUser($userId, $role)
{
    $user = User::findOrFail($userId);
    $user->assignRole($role); // Pastikan role sudah ada di database
    return response()->json([
        'message' => "Role '$role' berhasil diberikan ke user $user->name"
    ]);
}
}
