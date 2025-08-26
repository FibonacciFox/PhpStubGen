<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.ExceptionRegion
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ExceptionRegion extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\ExceptionRegionKind
     */
    public $Kind;

    /**
     * @var int
     */
    public $TryOffset;

    /**
     * @var int
     */
    public $TryLength;

    /**
     * @var int
     */
    public $HandlerOffset;

    /**
     * @var int
     */
    public $HandlerLength;

    /**
     * @var int
     */
    public $FilterOffset;

    /**
     * @var \System\Reflection\Metadata\EntityHandle
     */
    public $CatchType;

}
