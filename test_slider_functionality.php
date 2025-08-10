<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Slider functionality...\n";

try {
    // Verificar se há sliders
    $sliders = App\Models\Slider::all();
    echo "Total sliders: " . $sliders->count() . "\n";

    if ($sliders->count() > 0) {
        $slider = $sliders->first();
        echo "First slider ID: " . $slider->id . "\n";
        echo "First slider image: " . ($slider->image ?? 'null') . "\n";
        echo "First slider small_text: " . $slider->small_text . "\n";
        echo "First slider big_text: " . $slider->big_text . "\n";
        echo "First slider button_text: " . $slider->button_text . "\n";
    }

    // Verificar se o storage está configurado
    echo "\nTesting storage configuration...\n";
    $storagePath = storage_path('app/public/sliders');
    if (is_dir($storagePath)) {
        echo "Storage directory exists: " . $storagePath . "\n";
        $files = scandir($storagePath);
        echo "Files in storage: " . count($files) . "\n";
    } else {
        echo "Storage directory does not exist: " . $storagePath . "\n";
    }

    // Verificar se o link simbólico está configurado
    $publicPath = public_path('storage');
    if (is_link($publicPath)) {
        echo "Storage link exists: " . $publicPath . "\n";
    } else {
        echo "Storage link does not exist: " . $publicPath . "\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
