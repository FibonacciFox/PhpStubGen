<?php
declare(strict_types=1);

namespace SixLabors\Fonts\Exceptions;

/**
 * Stub generated from .NET type SixLabors.Fonts.Exceptions.InvalidFontTableException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Exception font loading can throw if it encounteres invalid data during font loading.
 */
class InvalidFontTableException extends \SixLabors\Fonts\Exceptions\InvalidFontFileException
{
    /**
     * @var string
     * Gets the table where the error originated.
     */
    public $Table;

}
