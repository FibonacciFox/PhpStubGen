<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.CommandLineSourceFile
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes a source file specification stored on command line arguments.
 */
class CommandLineSourceFile extends \System\ValueType
{
    /**
     * @var string
     * Resolved absolute path of the source file (does not contain wildcards).
     */
    public $Path;

    /**
     * @var bool
     * True if the input has been redirected from the standard input stream.
     */
    public $IsInputRedirected;

    /**
     * @var bool
     * True if the file should be treated as a script file.
     */
    public $IsScript;

}
