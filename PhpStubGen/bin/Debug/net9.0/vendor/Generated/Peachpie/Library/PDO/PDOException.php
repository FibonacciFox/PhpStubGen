<?php
declare(strict_types=1);

namespace Peachpie\Library\PDO;

/**
 * Stub generated from .NET type Peachpie.Library.PDO.PDOException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Exception raised by PDO objects
 */
class PDOException extends \Pchp\Library\Spl\RuntimeException
{
    /**
     * @var \Pchp\Core\PhpArray
     * Corresponds to  or . Can be changed.
     */
    public $errorInfo;

    /**
     * SQLSTATE error code.
     * @return string
     */
    public function getCode() {}

}
