<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.BuildErrorEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Arguments for error events
 */
class BuildErrorEventArgs extends \Microsoft\Build\Framework\LazyFormattedBuildEventArgs
{
    /**
     * @var string
     * The custom sub-type of the event.
     */
    public $Subcategory;

    /**
     * @var string
     * Code associated with event.
     */
    public $Code;

    /**
     * @var string
     * File associated with event.
     */
    public $File;

    /**
     * @var string
     * The project file which issued this event.
     */
    public $ProjectFile;

    /**
     * @var int
     * Line number of interest in associated file.
     */
    public $LineNumber;

    /**
     * @var int
     * Column number of interest in associated file.
     */
    public $ColumnNumber;

    /**
     * @var int
     * Ending line number of interest in associated file.
     */
    public $EndLineNumber;

    /**
     * @var int
     * Ending column number of interest in associated file.
     */
    public $EndColumnNumber;

    /**
     * @var string
     * A link pointing to more information about the error.
     */
    public $HelpLink;

}
