<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.UninitializedPropertyReadEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The arguments for an uninitialized property read event.
 */
class UninitializedPropertyReadEventArgs extends \Microsoft\Build\Framework\BuildMessageEventArgs
{
    /**
     * @var string
     * The name of the uninitialized property that was read.
     */
    public $PropertyName;

}
