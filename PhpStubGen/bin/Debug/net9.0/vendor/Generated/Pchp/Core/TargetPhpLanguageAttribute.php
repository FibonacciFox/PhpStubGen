<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.TargetPhpLanguageAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Assembly attribute specifying language option used to compile the assembly.
 */
class TargetPhpLanguageAttribute extends \System\Attribute
{
    /**
     * @var bool
     * Whether short open tags were enabled to compile the sources.
     */
    public $ShortOpenTag;

    /**
     * @var \System\Version
     * The language version of compiled sources. Can be null in case the version was not specified.
     */
    public $LanguageVersion;

}
