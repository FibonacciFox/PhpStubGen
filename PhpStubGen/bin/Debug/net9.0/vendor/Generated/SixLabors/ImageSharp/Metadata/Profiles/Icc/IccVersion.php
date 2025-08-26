<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Metadata\Profiles\Icc;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Metadata.Profiles.Icc.IccVersion
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the ICC profile version number.
 */
class IccVersion extends \System\ValueType
{
    /**
     * @var int
     * Gets the major version number.
     */
    public $Major;

    /**
     * @var int
     * Gets the minor version number.
     */
    public $Minor;

    /**
     * @var int
     * Gets the patch number.
     */
    public $Patch;

    /**
     * @param \SixLabors\ImageSharp\Metadata\Profiles\Icc\IccVersion $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return string
     */
    public function ToString() {}

}
