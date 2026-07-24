<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$catEkonomi = App\Models\Category::firstOrCreate(['name' => 'Berita ekonomi', 'slug' => 'berita-ekonomi']);
$catPublik = App\Models\Category::firstOrCreate(['name' => 'Berita publik', 'slug' => 'berita-publik']);

if (App\Models\News::count() == 0) {
    // create dummy news
    for ($i=1; $i<=6; $i++) {
        App\Models\News::create([
            'title' => 'Berita ' . $i,
            'slug' => 'berita-' . $i,
            'excerpt' => 'Excerpt berita ' . $i,
            'content' => 'Content berita ' . $i,
            'image_path' => 'media/berita' . (($i % 2) + 1) . '.png',
            'published_at' => now(),
            'is_active' => true,
            'category_id' => $i <= 3 ? $catEkonomi->id : $catPublik->id
        ]);
    }
} else {
    App\Models\News::query()->update(['category_id' => $catPublik->id]);
    App\Models\News::inRandomOrder()->take(5)->update(['category_id' => $catEkonomi->id]);
}
echo "Categories seeded.";
