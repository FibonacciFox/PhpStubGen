<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.ScriptAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Annotates a script class.
 */
class ScriptAttribute extends \System\Attribute
{
    /**
     * @var string
     * Script path relative to the root.
     */
    public $Path;

    /**
     * @var \System\DateTime
     * Last modified time of the source file (UTC). Can be default if not set.
     */
    public $LastModifiedTime;

    /**
     * @var bool
     * Gets value indicating whether the file is marked to be autoloaded for each request.
     */
    public $IsAutoloaded;

}
