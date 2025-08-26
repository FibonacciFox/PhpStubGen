<?php
declare(strict_types=1);

namespace System\Reflection\PortableExecutable;

/**
 * Stub generated from .NET type System.Reflection.PortableExecutable.PEBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PEBuilder
{
    /**
     * @var \System\Reflection\PortableExecutable\PEHeaderBuilder
     */
    public $Header;

    /**
     * @var bool
     */
    public $IsDeterministic;

    /**
     * @param \System\Reflection\Metadata\BlobBuilder $builder
     * @return \System\Reflection\Metadata\BlobContentId
     */
    public function Serialize($builder) {}

}
