<?php
declare(strict_types=1);

namespace Avalonia\Metadata;

/**
 * Stub generated from .NET type Avalonia.Metadata.AvaloniaListAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines how compiler should split avalonia list string value before parsing individual items.
 */
class AvaloniaListAttribute extends \System\Attribute
{
    /**
     * @var array
     * Separator used to split input string. Default value is ','.
     */
    public $Separators;

    /**
     * @var \System\StringSplitOptions
     * Split options used to split input string. Default value is RemoveEmptyEntries with TrimEntries.
     */
    public $SplitOptions;

}
