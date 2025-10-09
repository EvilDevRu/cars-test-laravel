<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Tabuna\Breadcrumbs\Trail;

Route::middleware(['platform'])
    ->prefix('cp')
    ->group(function (): void {
        /**
         * Клиенты.
         */
        Route::screen('/client', \App\Orchid\Screens\Client\ClientListScreen::class)
            ->name('client')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.index')
                ->push(__('client.title'), route('client')));

        Route::screen('/client/{id}', \App\Orchid\Screens\Client\ClientViewScreen::class)
            ->name('client.view')
            ->breadcrumbs(fn (Trail $trail, int $id) => $trail
                ->parent('client')
                ->push((string) $id, route('client')));

        Route::screen('/client/{id}/edit', \App\Orchid\Screens\Client\ClientEditScreen::class)
            ->name('client.edit')
            ->breadcrumbs(fn (Trail $trail, int $id) => $trail
                ->parent('client')
                ->push((string) $id, route('client')));

        /**
         * Заказы.
         */
        Route::get('/order/notifications', [\App\Orchid\Controllers\OrderController::class, 'notifications']);
        Route::get('/order/count', [\App\Orchid\Controllers\OrderController::class, 'count']);

        Route::screen('/order', \App\Orchid\Screens\Order\OrderListScreen::class)
            ->name('order')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.index')
                ->push(__('order.title'), route('order')));

        Route::screen('/order/{id}', \App\Orchid\Screens\Order\OrderViewScreen::class)
            ->name('order.view')
            ->breadcrumbs(fn (Trail $trail, int $id) => $trail
                ->parent('order')
                ->push((string) $id, route('order.view', $id)));

        Route::screen('/order/{id}/edit', \App\Orchid\Screens\Order\OrderEditScreen::class)
            ->name('order.edit')
            ->breadcrumbs(fn (Trail $trail, int $id) => $trail
                ->parent('order.view', $id)
                ->push(__('Edit')));

        //  todo: Нужен ли этот блок.
        Route::post('/order/edit/{id}/authorization', [\App\Orchid\Screens\Order\OrderEditScreen::class, 'authorization'])
            ->name('order.authorization');

        Route::post('/order/edit/{id}/deauthorization', [\App\Orchid\Screens\Order\OrderEditScreen::class, 'deauthorization'])
            ->name('order.deauthorization');

        Route::post('/order/edit/{id}/updateItem', [\App\Orchid\Screens\Order\OrderEditScreen::class, 'updateItem'])
            ->name('order.updateItem');

        Route::post('/order/switch-status/{id}', [\App\Orchid\Screens\Order\OrderEditScreen::class, 'switchStatus'])
            ->name('order.switch-status');

        Route::post('/order/cancel/{id}', [\App\Orchid\Screens\Order\OrderEditScreen::class, 'cancel'])
            ->name('order.cancel');

        //  --

        Route::screen('/history', \App\Orchid\Screens\History\HistoryListScreen::class)
            ->name('history')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.index')
                ->push(__('order.history'), route('history')));

        /**
         * Блюда.
         */
        Route::screen('/dish', \App\Orchid\Screens\Dish\DishListScreen::class)
            ->name('dish')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.index')
                ->push(__('dish.title'), route('dish')));

        Route::screen('/dish/{id}', \App\Orchid\Screens\Dish\DishViewScreen::class)
            ->name('dish.view')
            ->breadcrumbs(fn (Trail $trail, int $id) => $trail
                ->parent('dish')
                ->push((string) $id, route('dish.view', $id)));

        Route::screen('/dish/{id}/edit', \App\Orchid\Screens\Dish\DishEditScreen::class)
            ->name('dish.edit')
            ->breadcrumbs(fn (Trail $trail, int $id) => $trail
                ->parent('dish.view', $id)
                ->push(__('Edit'), route('dish.edit', $id)));

        /**
         * Кассовые смены.
         */
        Route::screen('/z-report', \App\Orchid\Screens\ZReport\ZReportListScreen::class)
            ->name('zreport')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.index')
                ->push(__('zReport.title'), route('zreport')));

        Route::screen('/z-report/{id}/edit', \App\Orchid\Screens\ZReport\ZReportEditScreen::class)
            ->name('zreport.edit')
            ->breadcrumbs(fn (Trail $trail, int $id) => $trail
                ->parent('zreport')
                ->push((string) $id, route('zreport')));

        /**
         * Фискальные чеки.
         */
        Route::screen('/check', \App\Orchid\Screens\Check\CheckListScreen::class)
            ->name('check')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.index')
                ->push(__('check.title'), route('check')));

        Route::screen('/check/{id}', \App\Orchid\Screens\Check\CheckViewScreen::class)
            ->name('check.view')
            ->breadcrumbs(fn (Trail $trail, int $id) => $trail
                ->parent('check')
                ->push((string) $id, route('check')));

        /**
         * Полуфабрикаты.
         */
        Route::screen('/semi-product', \App\Orchid\Screens\SemiProduct\SemiProductListScreen::class)
            ->name('semiProduct')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.index')
                ->push(__('semiProduct.title'), route('semiProduct')));

        Route::screen('/semi-product/{id}', \App\Orchid\Screens\SemiProduct\SemiProductViewScreen::class)
            ->name('semiProduct.view')
            ->breadcrumbs(fn (Trail $trail, int $id) => $trail
                ->parent('semiProduct')
                ->push((string) $id, route('semiProduct.view', $id)));

        Route::screen('/semi-product/{id}/edit', \App\Orchid\Screens\SemiProduct\SemiProductEditScreen::class)
            ->name('semiProduct.edit')
            ->breadcrumbs(fn (Trail $trail, int $id) => $trail
                ->parent('semiProduct.view', $id)
                ->push(__('Edit'), route('semiProduct.view', $id)));

        /**
         * Ингридиенты.
         */
        Route::screen('/ingredient', \App\Orchid\Screens\Ingredient\IngredientListScreen::class)
            ->name('nomenclature.ingredient')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.index')
                ->push(__('nomenclature.ingredients'), route('nomenclature.ingredient')));

        Route::screen('/ingredient/{id}/edit', \App\Orchid\Screens\Ingredient\IngredientEditScreen::class)
            ->name('nomenclature.ingredient.edit')
            ->breadcrumbs(fn (Trail $trail, int $id) => $trail
                ->parent('nomenclature.ingredient')
                ->push((string) $id, route('nomenclature.ingredient')));

        /**
         * Складские документы - Приходные накладные.
         */
        Route::screen('/warehouse-document-incoming', \App\Orchid\Screens\WarehouseDocumentIncoming\WarehouseDocumentIncomingListScreen::class)
            ->name('warehouseDocumentIncoming')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.index')
                ->push(__('warehouseDocumentIncoming.title'), route('warehouseDocumentIncoming')));

        Route::screen('/warehouse-document-incoming/{id}', \App\Orchid\Screens\WarehouseDocumentIncoming\WarehouseDocumentIncomingViewScreen::class)
            ->name('warehouseDocumentIncoming.view')
            ->breadcrumbs(fn (Trail $trail, int $id) => $trail
                ->parent('warehouseDocumentIncoming')
                ->push((string) $id, route('warehouseDocumentIncoming', $id)));

        Route::screen('/warehouse-document-incoming/{id}/edit', \App\Orchid\Screens\WarehouseDocumentIncoming\WarehouseDocumentIncomingEditScreen::class)
            ->name('warehouseDocumentIncoming.edit')
            ->breadcrumbs(fn (Trail $trail, int $id) => $trail
                ->parent('warehouseDocumentIncoming.view', $id)
                ->push(__('Edit')));    //fixme

        /**
         * Места.
         */
        Route::screen('/place', \App\Orchid\Screens\Place\PlaceListScreen::class)
            ->name('place')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.index')
                ->push(__('place.title'), route('place')));

        Route::screen('/place/{id}/edit', \App\Orchid\Screens\Place\PlaceEditScreen::class)
            ->name('place.edit')
            ->breadcrumbs(fn (Trail $trail, int $id) => $trail
                ->parent('place')
                ->push((string) $id, route('place')));

        /**
         * Отчеты.
         */
        Route::screen('/report/finance', \App\Orchid\Screens\ReportFinance\ReportFinanceListScreen::class)
            ->name('report.finance')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.index')
                ->push(__('report.finance.title'), route('report.finance')));

        Route::screen('/report/sells', \App\Orchid\Screens\ReportSells\ReportSellsListScreen::class)
            ->name('report.sells')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.index')
                ->push(__('report.sells.title'), route('report.sells')));

        Route::screen('/report/couriers', \App\Orchid\Screens\ReportCourier\ReportCourierListScreen::class)
            ->name('report.courier')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.index')
                ->push(__('report.courier.title'), route('report.courier')));

        /**
         * Финансы.
         */
        Route::screen('/finance/transaction', \App\Orchid\Screens\Finance\Transaction\FinanceTransactionListScreen::class)
            ->name('finance.transaction')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.index')
                ->push(__('financeTransaction.title'), route('finance.transaction')));

        /**
         * Смены сотрудников.
         */
        Route::screen('/user-shift', \App\Orchid\Screens\UserShift\UserShiftListScreen::class)
            ->name('userShift')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.index')
                ->push(__('userShift.title'), route('userShift')));

        Route::screen('/user-shift/{id}', \App\Orchid\Screens\UserShift\UserShiftViewScreen::class)
            ->name('userShift.view')
            ->breadcrumbs(fn (Trail $trail, int $id) => $trail
                ->parent('userShift')
                ->push((string) $id, route('userShift')));

        /**
         * Маршруты курьеров.
         */
        Route::screen('/courier-route', \App\Orchid\Screens\CourierRoute\CourierRouteListScreen::class)
            ->name('courierRoute')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.index')
                ->push(__('courierRoute.title'), route('courierRoute')));

        Route::screen('/courier-route/{id}', \App\Orchid\Screens\CourierRoute\CourierRouteViewScreen::class)
            ->name('courierRoute.view')
            ->breadcrumbs(fn (Trail $trail, int $id) => $trail
                ->parent('courierRoute')
                ->push((string) $id, route('courierRoute')));

        /**
         * Зоны доставки.
         */
        Route::screen('/delivery-zone', \App\Orchid\Screens\DeliveryZone\DeliveryZoneListScreen::class)
            ->name('deliveryZone')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.index')
                ->push(__('deliveryZone.title'), route('deliveryZone')));

        Route::screen('/delivery-zone/{id}', \App\Orchid\Screens\DeliveryZone\DeliveryZoneViewScreen::class)
            ->name('deliveryZone.view')
            ->breadcrumbs(fn (Trail $trail, int $id) => $trail
                ->parent('deliveryZone')
                ->push((string) $id, route('deliveryZone.view', $id)));

        Route::screen('/delivery-zone/{id}/edit', \App\Orchid\Screens\DeliveryZone\DeliveryZoneEditScreen::class)
            ->name('deliveryZone.edit')
            ->breadcrumbs(fn (Trail $trail, int $id) => $trail
                ->parent('deliveryZone.view', $id)
                ->push(__('Edit'), route('deliveryZone.view', $id)));
    });
