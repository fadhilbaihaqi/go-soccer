<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRoles
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        // $rolesArray = [
        //     [
        //         "id"   => 1,
        //         "name" => "Super Admin"
        //     ],
        //     [
        //         "id"   => 2,
        //         "name" => "Admin"
        //     ],
        //     [
        //         "id"   => 3,
        //         "name" => "User"
        //     ]
        // ];

        // foreach ($rolesArray as $value) {
        //     if (in_array($value['name'],  $roles) && auth()->user()->role_id !== $value['id']) {
        //         abort(403);
        //     }
        // }

        // jika role mengandung karakter | maka dipecah menjadi array jika tidak ada maka buat dalam array
        $roles = strpos($role, '|') ? explode('|', $role) : [$role];
        foreach ($roles as $value) {
            if ($value === 'Super Admin' && auth()->user()->role_id === 1) {
                return $next($request);
            }

            if ($value === 'Admin' && auth()->user()->role_id === 2) {
                return $next($request);
            }

            if ($value === 'User' && auth()->user()->role_id === 3) {
                return $next($request);
            }
        }

        abort(403);
    }
}
