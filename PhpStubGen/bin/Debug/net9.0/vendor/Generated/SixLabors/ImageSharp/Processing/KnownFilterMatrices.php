<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.KnownFilterMatrices
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A collection of known  values for composing filters
 */
abstract class KnownFilterMatrices
{
    /**
     * @var \SixLabors\ImageSharp\ColorMatrix
     * Gets a filter recreating Achromatomaly (Color desensitivity) color blindness
     */
    public static $AchromatomalyFilter;

    /**
     * @var \SixLabors\ImageSharp\ColorMatrix
     * Gets a filter recreating Achromatopsia (Monochrome) color blindness.
     */
    public static $AchromatopsiaFilter;

    /**
     * @var \SixLabors\ImageSharp\ColorMatrix
     * Gets a filter recreating Deuteranomaly (Green-Weak) color blindness.
     */
    public static $DeuteranomalyFilter;

    /**
     * @var \SixLabors\ImageSharp\ColorMatrix
     * Gets a filter recreating Deuteranopia (Green-Blind) color blindness.
     */
    public static $DeuteranopiaFilter;

    /**
     * @var \SixLabors\ImageSharp\ColorMatrix
     * Gets a filter recreating Protanomaly (Red-Weak) color blindness.
     */
    public static $ProtanomalyFilter;

    /**
     * @var \SixLabors\ImageSharp\ColorMatrix
     * Gets a filter recreating Protanopia (Red-Blind) color blindness.
     */
    public static $ProtanopiaFilter;

    /**
     * @var \SixLabors\ImageSharp\ColorMatrix
     * Gets a filter recreating Tritanomaly (Blue-Weak) color blindness.
     */
    public static $TritanomalyFilter;

    /**
     * @var \SixLabors\ImageSharp\ColorMatrix
     * Gets a filter recreating Tritanopia (Blue-Blind) color blindness.
     */
    public static $TritanopiaFilter;

    /**
     * @var \SixLabors\ImageSharp\ColorMatrix
     * Gets an approximated black and white filter
     */
    public static $BlackWhiteFilter;

    /**
     * @var \SixLabors\ImageSharp\ColorMatrix
     * Gets a filter recreating an old Kodachrome camera effect.
     */
    public static $KodachromeFilter;

    /**
     * @var \SixLabors\ImageSharp\ColorMatrix
     * Gets a filter recreating an old Lomograph camera effect.
     */
    public static $LomographFilter;

    /**
     * @var \SixLabors\ImageSharp\ColorMatrix
     * Gets a filter recreating an old Polaroid camera effect.
     */
    public static $PolaroidFilter;

    /**
     * Create a brightness filter matrix using the given amount.
     * @param float $amount The proportion of the conversion. Must be greater than or equal to 0.
     * @return \SixLabors\ImageSharp\ColorMatrix The
     */
    public static function CreateBrightnessFilter($amount) {}

    /**
     * Create a contrast filter matrix using the given amount.
     * @param float $amount The proportion of the conversion. Must be greater than or equal to 0.
     * @return \SixLabors\ImageSharp\ColorMatrix The
     */
    public static function CreateContrastFilter($amount) {}

    /**
     * Create a grayscale filter matrix using the given amount using the formula as specified by ITU-R Recommendation BT.601.
     * @param float $amount The proportion of the conversion. Must be between 0 and 1.
     * @return \SixLabors\ImageSharp\ColorMatrix The
     */
    public static function CreateGrayscaleBt601Filter($amount) {}

    /**
     * Create a grayscale filter matrix using the given amount using the formula as specified by ITU-R Recommendation BT.709.
     * @param float $amount The proportion of the conversion. Must be between 0 and 1.
     * @return \SixLabors\ImageSharp\ColorMatrix The
     */
    public static function CreateGrayscaleBt709Filter($amount) {}

    /**
     * Create a hue filter matrix using the given angle in degrees.
     * @param float $degrees The angle of rotation in degrees.
     * @return \SixLabors\ImageSharp\ColorMatrix The
     */
    public static function CreateHueFilter($degrees) {}

    /**
     * Create an invert filter matrix using the given amount.
     * @param float $amount The proportion of the conversion. Must be between 0 and 1.
     * @return \SixLabors\ImageSharp\ColorMatrix The
     */
    public static function CreateInvertFilter($amount) {}

    /**
     * Create an opacity filter matrix using the given amount.
     * @param float $amount The proportion of the conversion. Must be between 0 and 1.
     * @return \SixLabors\ImageSharp\ColorMatrix The
     */
    public static function CreateOpacityFilter($amount) {}

    /**
     * Create a saturation filter matrix using the given amount.
     * @param float $amount The proportion of the conversion. Must be greater than or equal to 0.
     * @return \SixLabors\ImageSharp\ColorMatrix The
     */
    public static function CreateSaturateFilter($amount) {}

    /**
     * Create a lightness filter matrix using the given amount.
     * @param float $amount The proportion of the conversion. Must be greater than or equal to 0.
     * @return \SixLabors\ImageSharp\ColorMatrix The
     */
    public static function CreateLightnessFilter($amount) {}

    /**
     * Create a sepia filter matrix using the given amount. The formula used matches the svg specification.
     * @param float $amount The proportion of the conversion. Must be between 0 and 1.
     * @return \SixLabors\ImageSharp\ColorMatrix The
     */
    public static function CreateSepiaFilter($amount) {}

}
