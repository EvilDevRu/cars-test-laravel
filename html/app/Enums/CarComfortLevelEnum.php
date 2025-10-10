<?php

namespace App\Enums;

enum CarComfortLevelEnum: int
{
    case ECONOMY = 1;
    case COMFORT = 2;
    case BUSINESS = 3;
    case PREMIUM = 4;
    case LUXURY = 5;

    /**
     * Получить название уровня комфорта
     */
    public function label(): string
    {
        return match($this) {
            self::ECONOMY => 'Эконом',
            self::COMFORT => 'Комфорт',
            self::BUSINESS => 'Бизнес',
            self::PREMIUM => 'Премиум',
            self::LUXURY => 'Люкс',
        };
    }

    /**
     * Получить описание уровня комфорта
     */
    public function description(): string
    {
        return match($this) {
            self::ECONOMY => 'Базовые опции, экономичный расход',
            self::COMFORT => 'Стандартные опции, хорошая комплектация',
            self::BUSINESS => 'Расширенные опции, высокий комфорт',
            self::PREMIUM => 'Премиальные материалы, максимальный комфорт',
            self::LUXURY => 'Элитная комплектация, эксклюзивные опции',
        };
    }

    /**
     * Получить все значения в формате для select
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }
        return $options;
    }

    /**
     * Получить все уровни с полной информацией
     */
    public static function all(): array
    {
        return array_map(function ($case) {
            return [
                'value' => $case->value,
                'label' => $case->label(),
                'description' => $case->description(),
            ];
        }, self::cases());
    }

    /**
     * Проверить, является ли уровень премиальным
     */
    public function isPremium(): bool
    {
        return in_array($this, [self::PREMIUM, self::LUXURY]);
    }

    /**
     * Получить следующий уровень комфорта
     */
    public function nextLevel(): ?self
    {
        return match($this) {
            self::ECONOMY => self::COMFORT,
            self::COMFORT => self::BUSINESS,
            self::BUSINESS => self::PREMIUM,
            self::PREMIUM => self::LUXURY,
            self::LUXURY => null,
        };
    }

    /**
     * Получить предыдущий уровень комфорта
     */
    public function previousLevel(): ?self
    {
        return match($this) {
            self::LUXURY => self::PREMIUM,
            self::PREMIUM => self::BUSINESS,
            self::BUSINESS => self::COMFORT,
            self::COMFORT => self::ECONOMY,
            self::ECONOMY => null,
        };
    }
}
