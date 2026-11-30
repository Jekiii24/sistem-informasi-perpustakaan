<?php

declare(strict_types=1);

use App\Http\Requests\StoreBookRequest;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$user = User::where('role', 'admin')->first();
Auth::login($user);

$request = new StoreBookRequest;
$rules = $request->rules();

$validationData = [
    'category_id' => 1,
    'title' => 'Test Book',
    'isbn' => '1234567890',
    'author' => 'Test Author',
    'publisher' => 'Test Publisher',
    'stock' => 5,
    'description' => 'Test Description',
    'cover_image' => 'test.jpg',
];

try {
    $validated = $request->validated($validationData);
    echo "Validation passed\n";

    // Check if cover_image validation works
    $coverImageRule = $rules['cover_image'];
    if (is_array($coverImageRule)) {
        $coverImageRules = $coverImageRule;
        $hasImageRule = false;
        foreach ($coverImageRules as $rule) {
            if (str_contains($rule, 'image')) {
                $hasImageRule = true;
                break;
            }
        }
        if ($hasImageRule) {
            echo "Cover image validation rule found\n";
        }
    }

    echo "Test completed successfully\n";
} catch (ValidationException $e) {
    echo "Validation failed:\n";
    foreach ($e->errors()->all() as $error) {
        echo ' - '.$error."\n";
    }
}
