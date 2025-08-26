<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.ErrorContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides information surrounding an error.
 */
class ErrorContext
{
    /**
     * @var \System\Exception
     * Gets the error.
     */
    public $Error;

    /**
     * @var \System\Object
     * Gets the original object that caused the error.
     */
    public $OriginalObject;

    /**
     * @var \System\Object
     * Gets the member that caused the error.
     */
    public $Member;

    /**
     * @var string
     * Gets the path of the JSON location where the error occurred.
     */
    public $Path;

    /**
     * @var bool
     * Gets or sets a value indicating whether this  is handled.
     */
    public $Handled;

}
