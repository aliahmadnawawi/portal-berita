<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$items = App\Models\Category::query()->orderBy('name')->get(['slug','name']);
foreach($items as $it){ echo $it->slug.':'.$it->name.PHP_EOL; }
