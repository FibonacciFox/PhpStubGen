<?php
declare(strict_types=1);

namespace Avalonia\Media\Transformation;

/**
 * Stub generated from .NET type Avalonia.Media.Transformation.TransformOperations
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains a list of  that represent primitive transforms that will be applied in declared order.
 */
class TransformOperations implements \Avalonia\Media\ITransform
{
    /**
     * @var \Avalonia\Media\Transformation\TransformOperations
     */
    public static $Identity;

    /**
     * @var bool
     * Returns whether all operations combined together produce the identity matrix.
     */
    public $IsIdentity;

    /**
     * @var \Avalonia\Matrix
     */
    public $Value;

    /**
     * @param string $s
     * @return \Avalonia\Media\Transformation\TransformOperations
     */
    public static function Parse($s) {}

    /**
     * @param int $capacity
     * @return \Avalonia\Media\Transformation\TransformOperations\Builder
     */
    public static function CreateBuilder($capacity) {}

    /**
     * @param \Avalonia\Media\Transformation\TransformOperations $from
     * @param \Avalonia\Media\Transformation\TransformOperations $to
     * @param float $progress
     * @return \Avalonia\Media\Transformation\TransformOperations
     */
    public static function Interpolate($from, $to, $progress) {}

    /**
     * @return \Avalonia\Matrix
     */
    public function get_Value() {}

}
