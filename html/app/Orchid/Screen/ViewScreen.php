<?php

declare(strict_types=1);

namespace App\Orchid\Screen;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;
use Orchid\Crud\Layouts\ResourceFields;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Screen;

abstract class ViewScreen extends Screen
{
    protected $model;

    public function query(): iterable
    {
        $id = Request::route('id');
        $query = (new $this->model())::with($this->with());

        try {
            $query = $query->withTrashed();
        } catch (\Throwable $exception) {}

        $this->model = $query->findOrFail($id);

        return [
            ResourceFields::PREFIX => $this->model,
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Button::make(__('system.delete'))
                ->novalidate()
                ->class('btn btn-link icon-link gap-2 text-danger')
                ->confirm(__('system.confirmDelete'))
                ->canSee($this->can('delete', $this->model))
                ->method('delete')
                ->icon('bs.trash'),

            Button::make(__('system.delete'))
                ->novalidate()
                ->class('btn btn-link icon-link gap-2 text-danger')
                ->confirm(__('system.confirmForceDelete'))
                ->canSee($this->can('forceDelete', $this->model))
                ->method('forceDelete')
                ->icon('bs.trash'),

            Button::make(__('system.restore'))
                ->novalidate()
                ->class('btn btn-link icon-link gap-2 text-success')
                ->confirm(__('system.confirmRestore'))
                ->canSee($this->can('restore', $this->model))
                ->method('restore')
                ->icon('bs.arrow-clockwise'),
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
