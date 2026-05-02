<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Support\Str;

$categories = Service::whereNotNull('category')->distinct()->pluck('category');
foreach ($categories as $cat) {
    if ($cat) {
        ServiceCategory::firstOrCreate(
            ['slug' => Str::slug($cat)],
            ['name' => ucfirst($cat)]
        );
        echo "Created category: " . ucfirst($cat) . "\n";
    }
}

$services = Service::all();
foreach ($services as $svc) {
    if ($svc->category) {
        $cat = ServiceCategory::where('slug', Str::slug($svc->category))->first();
        if ($cat) {
            $svc->update(['service_category_id' => $cat->id]);
            echo "Updated service: " . $svc->name . " with category ID: " . $cat->id . "\n";
        }
    }
}
echo "Migration completed.\n";
