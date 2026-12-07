<?php

namespace App\Providers;

use Illuminate\Database\Query\Builder;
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
        // `->whereContains('name', $search)`: a "contains" search where % and _ in the text are plain characters.
        Builder::macro('whereContains', function (string $column, string $search, string $boolean = 'and') {
            /** @var Builder $this */
            $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search);

            return $this->whereRaw($this->getGrammar()->wrap($column)." like ? escape '!'", ["%{$escaped}%"], $boolean);
        });

        Builder::macro('orWhereContains', function (string $column, string $search) {
            /** @var Builder $this */
            return $this->whereContains($column, $search, 'or');
        });
    }
}
