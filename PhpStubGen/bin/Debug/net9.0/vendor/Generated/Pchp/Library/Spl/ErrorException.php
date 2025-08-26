<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.ErrorException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An Error Exception.
 */
class ErrorException extends \Pchp\Library\Spl\Exception
{
    /**
     * @param string $message
     * @param int $code
     * @param int $severity
     * @param string $filename
     * @param int $lineno
     * @param \Pchp\Library\Spl\Exception $previous
     * @return void
     */
    public function __construct($message = null, $code = null, $severity = null, $filename = null, $lineno = null, $previous = null) {}

    /**
     * @return int
     */
    public function getSeverity() {}

}
