<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Metadata\Profiles\Icc;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Metadata.Profiles.Icc.IccTagDataEntry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The data of an ICC tag entry
 */
abstract class IccTagDataEntry
{
    /**
     * @var \SixLabors\ImageSharp\Metadata\Profiles\Icc\IccTypeSignature
     * Gets the type Signature
     */
    public $Signature;

    /**
     * @var \SixLabors\ImageSharp\Metadata\Profiles\Icc\IccProfileTag
     * Gets or sets the tag Signature
     */
    public $TagSignature;

    /**
     * @method bool Equals(\SixLabors\ImageSharp\Metadata\Profiles\Icc\IccTagDataEntry $other)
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

}
