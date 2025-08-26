<?php
declare(strict_types=1);

namespace Avalonia\Media\Transformation;

/**
 * Stub generated from .NET type Avalonia.Media.Transformation.TransformOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a single primitive transform (like translation, rotation, scale, etc.).
 */
class TransformOperation extends \System\ValueType
{
    /**
     * @var bool
     * Returns whether operation produces the identity matrix.
     */
    public $IsIdentity;

    /**
     * @var \Avalonia\Media\Transformation\TransformOperation
     * Returns new identity transform operation.
     */
    public static $Identity;

    /**
     * @method bool Equals(\Avalonia\Media\Transformation\TransformOperation $other)
     */
    /**
     * Bakes this operation to a transform matrix.
     * @return void
     */
    public function Bake() {}

    /**
     * @return string
     */
    public function ToString() {}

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
