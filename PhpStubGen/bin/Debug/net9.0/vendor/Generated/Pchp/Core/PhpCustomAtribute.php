<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpCustomAtribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * PHP attribute annotation.
 */
class PhpCustomAtribute extends \System\Attribute
{
    /**
     * @var string
     * The attribute full type name.
     */
    public $TypeName;

    /**
     * @var array
     * The attribute arguments encoded as JSON string. Cannot be null.
     */
    public $Arguments;

}
