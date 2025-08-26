<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.PropertyInitialValueSetEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The argument for a property initial value set event.
 */
class PropertyInitialValueSetEventArgs extends \Microsoft\Build\Framework\BuildMessageEventArgs
{
    /**
     * @var string
     * The name of the property.
     */
    public $PropertyName;

    /**
     * @var string
     * The value of the property.
     */
    public $PropertyValue;

    /**
     * @var string
     * The source of the property.
     */
    public $PropertySource;

}
