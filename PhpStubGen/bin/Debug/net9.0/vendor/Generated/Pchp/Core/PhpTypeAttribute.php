<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpTypeAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Marks public class or interface declaration as a PHP type visible to the scripts from extension libraries.
 */
class PhpTypeAttribute extends \System\Attribute
{
    /**
     * @var string
     * Optional. Explicitly set type name.
     */
    public $ExplicitTypeName;

    /**
     * @var \Pchp\Core\PhpTypeAttribute\PhpTypeName
     * Indicates how to treat the type name.
     */
    public $TypeNameAs;

    /**
     * @var string
     * Optional. Relative path to the file where the type is defined.
     */
    public $FileName;

    /**
     * @var int
     * - 0: type is not selected to be autoloaded. - 1: type is marked to be autoloaded. - 2: type is marked to be autoloaded and it is the only unconditional declaration in its source file.
     */
    public $AutoloadFlag;

    /**
     * @var string
     * Named property used annotate the type declaration with minimum language version. Used only in compile-time.
     */
    public $MinimumLangVersion;

}
