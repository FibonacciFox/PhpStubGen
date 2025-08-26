<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Metadata\Profiles\Icc;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Metadata.Profiles.Icc.IccProfileId
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * ICC Profile ID
 */
class IccProfileId extends \System\ValueType
{
    /**
     * @var int
     * Gets the first part of the ID.
     */
    public $Part1;

    /**
     * @var int
     * Gets the second part of the ID.
     */
    public $Part2;

    /**
     * @var int
     * Gets the third part of the ID.
     */
    public $Part3;

    /**
     * @var int
     * Gets the fourth part of the ID.
     */
    public $Part4;

    /**
     * @var bool
     * Gets a value indicating whether the ID is set or just consists of zeros.
     */
    public $IsSet;

    /**
     * @method bool Equals(\SixLabors\ImageSharp\Metadata\Profiles\Icc\IccProfileId $other)
     */
    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return string
     */
    public function ToString() {}

}
