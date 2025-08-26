<?php
declare(strict_types=1);

namespace Pchp\Core\Reflection;

/**
 * Stub generated from .NET type Pchp.Core.Reflection.PhpStackTrace
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a stack trace in context of PHP application.
 */
class PhpStackTrace
{
    /**
     * @var string
     * Stack trace text formatted as PHP stack trace.
     */
    public $StackTrace;

    /**
     * @return string
     */
    public function GetFilename() {}

    /**
     * @return int
     */
    public function GetLine() {}

    /**
     * @return int
     */
    public function GetColumn() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return array
     */
    public function GetLines() {}

}
