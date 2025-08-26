<?php
declare(strict_types=1);

namespace Peachpie\Library\PDO;

/**
 * Stub generated from .NET type Peachpie.Library.PDO.PDO.ErrorInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Internal representation of PDO error.
 */
class ErrorInfo extends \System\ValueType
{
    /**
     * @method \Peachpie\Library\PDO\PDO\ErrorInfo Create(string $sqlstate, string $code, string $message)
     */
    /**
     * Create error info for a general PDO error.
     * @param string $message
     * @return \Peachpie\Library\PDO\PDO\ErrorInfo
     */
    public static function Create($message) {}

    /**
     * Gets array representation of the error according to .
     * @return \Pchp\Core\PhpArray
     */
    public function ToPhpErrorInfo() {}

}
