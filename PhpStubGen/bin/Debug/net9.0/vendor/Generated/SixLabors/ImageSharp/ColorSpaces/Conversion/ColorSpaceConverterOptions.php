<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\ColorSpaces\Conversion;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.ColorSpaces.Conversion.ColorSpaceConverterOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Configuration options for the  class.
 */
class ColorSpaceConverterOptions
{
    /**
     * @var \SixLabors\ImageSharp\ColorSpaces\CieXyz
     * Gets or sets the white point used for chromatic adaptation in conversions from/to XYZ color space. When default, no adaptation will be performed. Defaults to: .
     */
    public $WhitePoint;

    /**
     * @var \SixLabors\ImageSharp\ColorSpaces\CieXyz
     * Gets or sets the white point used *when creating* Luv/LChuv colors. (Luv/LChuv colors on the input already contain the white point information) Defaults to: .
     */
    public $TargetLuvWhitePoint;

    /**
     * @var \SixLabors\ImageSharp\ColorSpaces\CieXyz
     * Gets or sets the white point used *when creating* Lab/LChab colors. (Lab/LChab colors on the input already contain the white point information) Defaults to: .
     */
    public $TargetLabWhitePoint;

    /**
     * @var \SixLabors\ImageSharp\ColorSpaces\CieXyz
     * Gets or sets the white point used *when creating* HunterLab colors. (HunterLab colors on the input already contain the white point information) Defaults to: .
     */
    public $TargetHunterLabWhitePoint;

    /**
     * @var \SixLabors\ImageSharp\ColorSpaces\Conversion\RgbWorkingSpace
     * Gets or sets the target working space used *when creating* RGB colors. (RGB colors on the input already contain the working space information) Defaults to: .
     */
    public $TargetRgbWorkingSpace;

    /**
     * @var \SixLabors\ImageSharp\ColorSpaces\Conversion\IChromaticAdaptation
     * Gets or sets the chromatic adaptation method used. When null, no adaptation will be performed.
     */
    public $ChromaticAdaptation;

    /**
     * @var \System\Numerics\Matrix4x4
     * Gets or sets transformation matrix used in conversion to and from .
     */
    public $LmsAdaptationMatrix;

}
