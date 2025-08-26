<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.Exception
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * is the base class for all Exceptions in PHP 5, and the base class for all user exceptions in PHP 7.
 */
class Exception extends \System\Exception implements \Pchp\Library\Spl\Throwable
{
    /**
     * @var string
     * Exception message in CLR.
     */
    public $Message;

    /**
     * @param string $message
     * @param int $code
     * @param \Pchp\Library\Spl\Throwable $previous
     * @return void
     */
    public function __construct($message = null, $code = null, $previous = null) {}

    /**
     * @return int
     */
    public function getCode() {}

    /**
     * @return string
     */
    public function getFile() {}

    /**
     * @return int
     */
    public function getLine() {}

    /**
     * @return string
     */
    public function getMessage() {}

    /**
     * @return \Pchp\Library\Spl\Throwable
     */
    public function getPrevious() {}

    /**
     * @return \Pchp\Core\PhpArray
     */
    public function getTrace() {}

    /**
     * @return string
     */
    public function getTraceAsString() {}

    /**
     * @return void
     */
    public function __wakeup() {}

    /**
     * @return string
     */
    public function __toString() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return \System\Exception
     */
    public function GetBaseException() {}

    /**
     * @param \System\Runtime\Serialization\SerializationInfo $info
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @return void
     */
    public function GetObjectData($info, $context) {}

    /**
     * @return \System\Type
     */
    public function GetType() {}

}
