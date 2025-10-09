<?php

declare(strict_types=1);

namespace App\Orchid\Crud\Screens;

use Orchid\Crud\Action;
use Orchid\Crud\Requests\ActionRequest;

class ListScreen extends \Orchid\Crud\Screens\ListScreen
{
    public function action(ActionRequest $request)
    {
        /** @var Action $action */
        $action = $this->actions()
            ->filter(function (Action $action) use ($request) {
                return $action->name() === $request->query('_action');
            })->whenEmpty(function (): void {
                abort(405);
            })->first();

        return $action->handle($request->models());
    }
}
