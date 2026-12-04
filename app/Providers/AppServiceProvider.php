<?php

namespace App\Providers;

use App\Support\Money;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // MATERI 13 - Blade: directive kustom  @rupiah($angka)
        Blade::directive('rupiah', fn (string $expression) => "<?php echo \\".Money::class."::format({$expression}); ?>");
    }
}
