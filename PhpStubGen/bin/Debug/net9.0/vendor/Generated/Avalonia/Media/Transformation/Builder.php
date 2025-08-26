<?php
declare(strict_types=1);

namespace Avalonia\Media\Transformation;

/**
 * Stub generated from .NET type Avalonia.Media.Transformation.TransformOperations.Builder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Builder extends \System\ValueType
{
    /**
     * @method bool Equals(\Avalonia\Media\Transformation\TransformOperations\Builder $other)
     */
    /**
     * @param float $x
     * @param float $y
     * @return void
     */
    public function AppendTranslate($x, $y) {}

    /**
     * @param float $angle
     * @return void
     */
    public function AppendRotate($angle) {}

    /**
     * @param float $x
     * @param float $y
     * @return void
     */
    public function AppendScale($x, $y) {}

    /**
     * @param float $x
     * @param float $y
     * @return void
     */
    public function AppendSkew($x, $y) {}

    /**
     * @param \Avalonia\Matrix $matrix
     * @return void
     */
    public function AppendMatrix($matrix) {}

    /**
     * @return void
     */
    public function AppendIdentity() {}

    /**
     * @param \Avalonia\Media\Transformation\TransformOperation $toAdd
     * @return void
     */
    public function Append($toAdd) {}

    /**
     * @return \Avalonia\Media\Transformation\TransformOperations
     */
    public function Build() {}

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
