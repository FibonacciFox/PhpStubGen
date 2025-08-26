<?php
declare(strict_types=1);

namespace System\Reflection\Metadata\Ecma335;

/**
 * Stub generated from .NET type System.Reflection.Metadata.Ecma335.MetadataRootBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MetadataRootBuilder
{
    /**
     * @var string
     */
    public $MetadataVersion;

    /**
     * @var bool
     */
    public $SuppressValidation;

    /**
     * @var \System\Reflection\Metadata\Ecma335\MetadataSizes
     */
    public $Sizes;

    /**
     * @param \System\Reflection\Metadata\BlobBuilder $builder
     * @param int $methodBodyStreamRva
     * @param int $mappedFieldDataStreamRva
     * @return void
     */
    public function Serialize($builder, $methodBodyStreamRva, $mappedFieldDataStreamRva) {}

}
