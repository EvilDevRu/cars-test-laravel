<?php

declare(strict_types=1);

namespace App\Orchid\Screen;

use Illuminate\Database\Eloquent\Model;
use Orchid\Screen\Screen;

abstract class ListScreen extends Screen
{
    protected $model;

    public function query(): iterable
    {
        return [
            'models' => ($this->model)::with($this->with())
                ->filters($this->selection())
                ->filtersApply($this->filters())
                ->paginate(),
        ];
    }

    protected function can(string $abilities, Model|string|null $model = null): bool
    {
        return request()->user()->can($abilities, $model);
    }

    protected function with(): array
    {
        return [];
    }

    protected function filters(): array
    {
        return [];
    }

    protected function selection(): ?string
    {
        return null;
    }
}
