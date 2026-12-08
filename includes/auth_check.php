<?php

declare(strict_types=1);
require_once __DIR__ . '/functions.php';

if (empty($_SESSION['admin_id'])) {
    redirect('/admin/login.php');
}
