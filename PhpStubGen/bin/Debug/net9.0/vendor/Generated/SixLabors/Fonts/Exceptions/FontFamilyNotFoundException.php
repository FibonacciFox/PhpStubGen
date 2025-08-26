<?php
declare(strict_types=1);

namespace SixLabors\Fonts\Exceptions;

/**
 * Stub generated from .NET type SixLabors.Fonts.Exceptions.FontFamilyNotFoundException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Execption for detailing missing font familys.
 */
class FontFamilyNotFoundException extends \SixLabors\Fonts\Exceptions\FontException
{
    /**
     * @var string
     * Gets the name of the font familiy we failed to find.
     */
    public $FontFamily;

}
