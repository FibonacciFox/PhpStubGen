<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.EventDefinition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class EventDefinition extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\StringHandle
     */
    public $Name;

    /**
     * @var \System\Reflection\EventAttributes
     */
    public $Attributes;

    /**
     * @var \System\Reflection\Metadata\EntityHandle
     */
    public $Type;

    /**
     * @return \System\Reflection\Metadata\CustomAttributeHandleCollection
     */
    public function GetCustomAttributes() {}

    /**
     * @return \System\Reflection\Metadata\EventAccessors
     */
    public function GetAccessors() {}

}
