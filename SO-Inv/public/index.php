<?php

declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';
$csrf = Helpers\Guard::check(false);
require dirname(__DIR__) . '/views/layouts/main.php';
