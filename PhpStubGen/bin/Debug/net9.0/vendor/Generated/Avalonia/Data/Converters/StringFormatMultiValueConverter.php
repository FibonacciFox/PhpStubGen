<?php
declare(strict_types=1);

namespace Avalonia\Data\Converters;

/**
 * Stub generated from .NET type Avalonia.Data.Converters.StringFormatMultiValueConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A multi-value converter which calls
 */
class StringFormatMultiValueConverter implements \Avalonia\Data\Converters\IMultiValueConverter
{
    /**
     * @var \Avalonia\Data\Converters\IMultiValueConverter
     * Gets an inner value converter which will be called before the string format takes place.
     */
    public $Inner;

    /**
     * @var string
     * Gets the format string.
     */
    public $Format;

}
