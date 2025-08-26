<?php
declare(strict_types=1);

namespace System;

/**
 * Stub generated from .NET type System.Exception
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Exception implements \System\Runtime\Serialization\ISerializable
{
    /**
     * @var \System\Reflection\MethodBase
     */
    public $TargetSite;

    /**
     * @var string
     */
    public $Message;

    /**
     * @var \System\Collections\IDictionary
     */
    public $Data;

    /**
     * @var \System\Exception
     */
    public $InnerException;

    /**
     * @var string
     */
    public $HelpLink;

    /**
     * @var string
     */
    public $Source;

    /**
     * @var int
     */
    public $HResult;

    /**
     * @var string
     */
    public $StackTrace;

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
     * @return string
     */
    public function ToString() {}

    /**
     * @return \System\Type
     */
    public function GetType() {}

}
