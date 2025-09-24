<?php

namespace App\Enums;

enum StatusCelula: string
{
    case ATIVA = 'ativa';
    case INATIVA = 'inativa';

    public function getLabel(): string
    {
        return match($this) {
            self::ATIVA => 'Ativa',
            self::INATIVA => 'Inativa',
        };
    }

    public static function getOptions(): array
    {
        return [
            self::ATIVA->value => self::ATIVA->getLabel(),
            self::INATIVA->value => self::INATIVA->getLabel(),
        ];
    }
}
