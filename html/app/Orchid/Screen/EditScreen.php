<?php

declare(strict_types=1);

namespace App\Orchid\Screen;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;
use Orchid\Crud\Layouts\ResourceFields;
use Orchid\Screen\Screen;

abstract class EditScreen extends Screen
{
    protected $model;

    public function query(): iterable
    {
        $id = Request::route('id');
        $this->model = (new $this->model())::with($this->with())
            ->findOrFail($id);

        return [
            ResourceFields::PREFIX => $this->model,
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
}
