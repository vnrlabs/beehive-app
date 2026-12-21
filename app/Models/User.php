<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use VnrLabs\Beehive\UserManagement\LocalUser;

class User extends LocalUser implements AuthorizableContract
{
    use Authorizable, HasApiTokens, HasRoles;
}
