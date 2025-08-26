<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.AnalyzerReference
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an analyzer assembly reference that contains diagnostic analyzers.
 */
abstract class AnalyzerReference
{
    /**
     * @var string
     * Full path describing the location of the analyzer reference, or null if the reference has no location.
     */
    public $FullPath;

    /**
     * @var string
     * Path or name used in error messages to identity the reference.
     */
    public $Display;

    /**
     * @var \System\Object
     * A unique identifier for this analyzer reference.
     */
    public $Id;

}
