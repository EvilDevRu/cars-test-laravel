<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Commands\RentalCarCommand;
use App\Facades\CommandBus;
use App\Models\Car;
use App\Orchid\Layouts\Car\CarRentalSelection;
use App\Orchid\Layouts\Car\CarTable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Action;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class PlatformScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(Request $request): iterable
    {
        $date = $request->get('date');

        if (empty($date['start']) || empty($date['end'])) {
            Alert::error('Для начала выберите даты на которые хотите арендовать автомобиль');

            return [
                //  Упрощение для тестового задания.
                'models' => Car::query()
                    ->whereRaw('1=0')
                    ->paginate(),
                'date' => '',
            ];
        }

        $start = Carbon::parse($date['start']);
        $end = Carbon::parse($date['end']);

        return [
            'models' => Car::query()
                ->availableBetween($start, $end)
                ->allowedComfort($request->user())
                ->paginate(),
            'date' => $date,
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): ?string
    {
        return 'Dashboard';
    }

    /**
     * Display header description.
     */
    public function description(): ?string
    {
        return null;
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]
     */
    public function layout(): iterable
    {
        $user = Auth::user();
        if (!$user) {
            return [];
        }

        return [
            Layout::view('platform::partials.update-assets'),
            CarRentalSelection::class,
            CarTable::class,
        ];
    }

    public function rental(Request $request, Car $car, string $start, string $end): \Illuminate\Http\RedirectResponse
    {
        try {
            $rental = CommandBus::handle(new RentalCarCommand(
                userId: $request->user()->id,
                carId: $car->id,
                startDate: $start,
                endDate: $end,
            ));

            Toast::success("Автомобиль {$car->name} успешно арендован с {$rental->rental_start->format('d.m.Y')} по {$rental->rental_end->format('d.m.Y')}");
        } catch (ModelNotFoundException $e) {
            abort(404, 'Автомобиль или пользователь не найдены');
        } catch (\DomainException $e) {
            Toast::error($e->getMessage());
        }

        return back();
    }
}
