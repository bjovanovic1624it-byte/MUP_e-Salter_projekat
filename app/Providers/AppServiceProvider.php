<?php

namespace App\Providers;

use App\Models\DocumentType;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view): void {
            $navDocumentTypes = collect();

            try {
                DocumentType::ensureDefaultsExist();
                $navDocumentTypes = DocumentType::query()
                    ->where('is_active', true)
                    ->orderBy('id')
                    ->get();
            } catch (\Throwable) {
                $navDocumentTypes = collect(DocumentType::defaultDefinitions())
                    ->map(fn (array $item, int $index) => (object) array_merge($item, ['id' => $index + 1]));
            }

            $view->with('navDocumentTypes', $navDocumentTypes);
        });
    }
}
