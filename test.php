<?php
require 'vendor/autoload.php';

use App\Http\Middleware\RoleMiddleware;

$middleware = new RoleMiddleware();

var_dump(get_class($middleware));