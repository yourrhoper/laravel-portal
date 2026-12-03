<?php

namespace App\Models\Concerns;

trait HasColor
{
    // Возвращает цвет текста для плашки: чёрный на светлом фоне, белый на тёмном.
    public function textColor(): string
    {
        $hex = ltrim($this->color ?? '#6c757d', '#');
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        $brightness = ($r * 299 + $g * 587 + $b * 114) / 1000;

        return $brightness > 150 ? '#212529' : '#ffffff';
    }
}
