<?php

namespace App\Enums;

enum DiaSemana: string
{
    case SEGUNDA = 'segunda';
    case TERCA = 'terca';
    case QUARTA = 'quarta';
    case QUINTA = 'quinta';
    case SEXTA = 'sexta';
    case SABADO = 'sabado';
    case DOMINGO = 'domingo';

    public function getLabel(): string
    {
        return match($this) {
            self::SEGUNDA => 'Segunda-feira',
            self::TERCA => 'Terça-feira',
            self::QUARTA => 'Quarta-feira',
            self::QUINTA => 'Quinta-feira',
            self::SEXTA => 'Sexta-feira',
            self::SABADO => 'Sábado',
            self::DOMINGO => 'Domingo',
        };
    }

    public static function getOptions(): array
    {
        return [
            self::SEGUNDA->value => self::SEGUNDA->getLabel(),
            self::TERCA->value => self::TERCA->getLabel(),
            self::QUARTA->value => self::QUARTA->getLabel(),
            self::QUINTA->value => self::QUINTA->getLabel(),
            self::SEXTA->value => self::SEXTA->getLabel(),
            self::SABADO->value => self::SABADO->getLabel(),
            self::DOMINGO->value => self::DOMINGO->getLabel(),
        ];
    }
}
