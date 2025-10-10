<?php

declare(strict_types=1);

namespace App\Orchid\Layouts\Car;

use App\Enums\CarComfortLevelEnum;
use App\Models\Car;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;

class CarTable extends Table
{
    /**
     * Data source.
     *
     * The name of the key to fetch it from the query.
     * The results of which will be elements of the table.
     *
     * @var string
     */
    protected $target = 'models';

    /**
     * Get the table cells to be displayed.
     *
     * @return TD[]
     * @throws \ReflectionException
     */
    protected function columns(): iterable
    {
        return [
            TD::make('id'),
            TD::make('name', 'Name'),
            TD::make('comfort_level_id', 'Comfort')
                ->render(fn (Car $car) => CarComfortLevelEnum::tryFrom($car->comfort_level_id)->label()),
            TD::make(__('Actions'))
                ->alignRight()
                ->cantHide()
                ->width('100px')
                ->render(fn (Car $model) => Group::make([
                    Button::make('GET')
                        ->class('btn btn-primary')
                        ->confirm('Get?')
                        ->method('rental')
                        ->parameters([
                            'car' => $model->id,
                            'start' => request('date.start', now()->format('Y-m-d')),
                            'end' => request('date.end', now()->addDay()->format('Y-m-d')),
                        ]),
                ])),
        ];
    }

    /**
     * @return bool
     */
    protected function hoverable(): bool
    {
        return true;
    }
}
