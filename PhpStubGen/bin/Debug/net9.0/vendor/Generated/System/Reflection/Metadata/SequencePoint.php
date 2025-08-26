<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.SequencePoint
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SequencePoint extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\DocumentHandle
     */
    public $Document;

    /**
     * @var int
     */
    public $Offset;

    /**
     * @var int
     */
    public $StartLine;

    /**
     * @var int
     */
    public $EndLine;

    /**
     * @var int
     */
    public $StartColumn;

    /**
     * @var int
     */
    public $EndColumn;

    /**
     * @var bool
     */
    public $IsHidden;

    /**
     * @method bool Equals(\System\Reflection\Metadata\SequencePoint $other)
     */
    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

}
