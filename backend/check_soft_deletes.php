<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "role_admin table has deleted_at: " . (Schema::hasColumn('role_admin', 'deleted_at') ? 'YES' : 'NO') . PHP_EOL;
echo "permission_role table has deleted_at: " . (Schema::hasColumn('permission_role', 'deleted_at') ? 'YES' : 'NO') . PHP_EOL;
