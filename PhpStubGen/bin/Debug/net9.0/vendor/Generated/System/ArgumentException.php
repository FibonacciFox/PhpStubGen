<?php
declare(strict_types=1);

namespace System;

/**
 * Stub generated from .NET type System.ArgumentException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ArgumentException extends \System\SystemException
{
    /**
     * @var string
     */
    public $Message;

    /**
     * @var string
     */
    public $ParamName;

    /**
     * @param \System\Runtime\Serialization\SerializationInfo $info
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @return void
     */
    public function GetObjectData($info, $context) {}

    /**
     * @param string $argument
     * @param string $paramName
     * @return void
     */
    public static function ThrowIfNullOrEmpty($argument, $paramName = null) {}

    /**
     * @param string $argument
     * @param string $paramName
     * @return void
     */
    public static function ThrowIfNullOrWhiteSpace($argument, $paramName = null) {}

}
