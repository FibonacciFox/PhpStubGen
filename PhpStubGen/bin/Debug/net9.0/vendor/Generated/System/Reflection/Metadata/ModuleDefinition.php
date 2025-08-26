<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.ModuleDefinition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ModuleDefinition extends \System\ValueType
{
    /**
     * @var int
     */
    public $Generation;

    /**
     * @var \System\Reflection\Metadata\StringHandle
     */
    public $Name;

    /**
     * @var \System\Reflection\Metadata\GuidHandle
     */
    public $Mvid;

    /**
     * @var \System\Reflection\Metadata\GuidHandle
     */
    public $GenerationId;

    /**
     * @var \System\Reflection\Metadata\GuidHandle
     */
    public $BaseGenerationId;

    /**
     * @return \System\Reflection\Metadata\CustomAttributeHandleCollection
     */
    public function GetCustomAttributes() {}

}
