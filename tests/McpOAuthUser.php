<?php

namespace Xentixar\FilamentContent\Tests;

use Laravel\Passport\Contracts\OAuthenticatable;
use Laravel\Passport\HasApiTokens;

class McpOAuthUser extends User implements OAuthenticatable
{
    use HasApiTokens;

    protected $table = 'users';
}
