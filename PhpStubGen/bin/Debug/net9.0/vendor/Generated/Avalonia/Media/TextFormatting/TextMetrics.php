<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.TextMetrics
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A metric that holds information about text specific measurements.
 */
class TextMetrics extends \System\ValueType
{
    /**
     * @var float
     * Em size of font used to format and display text
     */
    public $FontRenderingEmSize;

    /**
     * @var float
     * Gets the recommended distance above the baseline.
     */
    public $Ascent;

    /**
     * @var float
     * Gets the recommended distance under the baseline.
     */
    public $Descent;

    /**
     * @var float
     * Gets the recommended additional space between two lines of text.
     */
    public $LineGap;

    /**
     * @var float
     * Gets the estimated line height.
     */
    public $LineHeight;

    /**
     * @var float
     * Gets a value that indicates the thickness of the underline.
     */
    public $UnderlineThickness;

    /**
     * @var float
     * Gets a value that indicates the distance of the underline from the baseline.
     */
    public $UnderlinePosition;

    /**
     * @var float
     * Gets a value that indicates the thickness of the underline.
     */
    public $StrikethroughThickness;

    /**
     * @var float
     * Gets a value that indicates the distance of the strikethrough from the baseline.
     */
    public $StrikethroughPosition;

    /**
     * @method bool Equals(\Avalonia\Media\TextFormatting\TextMetrics $other)
     */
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
