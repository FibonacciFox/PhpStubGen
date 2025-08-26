<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.ManifestResource
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ManifestResource extends \System\ValueType
{
    /**
     * @var int
     */
    public $Offset;

    /**
     * @var \System\Reflection\ManifestResourceAttributes
     */
    public $Attributes;

    /**
     * @var \System\Reflection\Metadata\StringHandle
     */
    public $Name;

    /**
     * @var \System\Reflection\Metadata\EntityHandle
     */
    public $Implementation;

    /**
     * @return \System\Reflection\Metadata\CustomAttributeHandleCollection
     */
    public function GetCustomAttributes() {}

}
