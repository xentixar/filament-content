<?php

namespace Xentixar\FilamentContent\Tests;

use Laravel\Sanctum\HasApiTokens;

class McpTokenUser extends User
{
    use HasApiTokens;

    protected $table = 'users';
}
