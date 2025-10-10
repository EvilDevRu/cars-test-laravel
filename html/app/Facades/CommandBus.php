<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static mixed handle(object $command)
 */
class CommandBus extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \League\Tactician\CommandBus::class;
    }
}
