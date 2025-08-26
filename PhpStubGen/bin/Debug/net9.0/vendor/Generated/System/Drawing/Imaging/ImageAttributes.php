<?php
declare(strict_types=1);

namespace System\Drawing\Imaging;

/**
 * Stub generated from .NET type System.Drawing.Imaging.ImageAttributes
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ImageAttributes implements \System\ICloneable, \System\IDisposable
{
    /**
     * @method void ClearColorKey(\System\Drawing\Imaging\ColorAdjustType $type)
     * @method void ClearColorMatrix(\System\Drawing\Imaging\ColorAdjustType $type)
     * @method void ClearGamma(\System\Drawing\Imaging\ColorAdjustType $type)
     * @method void ClearNoOp(\System\Drawing\Imaging\ColorAdjustType $type)
     * @method void ClearOutputChannel(\System\Drawing\Imaging\ColorAdjustType $type)
     * @method void ClearOutputChannelColorProfile(\System\Drawing\Imaging\ColorAdjustType $type)
     * @method void ClearRemapTable(\System\Drawing\Imaging\ColorAdjustType $type)
     * @method void ClearThreshold(\System\Drawing\Imaging\ColorAdjustType $type)
     * @method void SetColorKey(\System\Drawing\Color $colorLow, \System\Drawing\Color $colorHigh, \System\Drawing\Imaging\ColorAdjustType $type)
     * @method void SetColorMatrices(\System\Drawing\Imaging\ColorMatrix $newColorMatrix, \System\Drawing\Imaging\ColorMatrix $grayMatrix, \System\Drawing\Imaging\ColorMatrixFlag $flags)
     * @method void SetColorMatrices(\System\Drawing\Imaging\ColorMatrix $newColorMatrix, \System\Drawing\Imaging\ColorMatrix $grayMatrix, \System\Drawing\Imaging\ColorMatrixFlag $mode, \System\Drawing\Imaging\ColorAdjustType $type)
     * @method void SetColorMatrix(\System\Drawing\Imaging\ColorMatrix $newColorMatrix, \System\Drawing\Imaging\ColorMatrixFlag $flags)
     * @method void SetColorMatrix(\System\Drawing\Imaging\ColorMatrix $newColorMatrix, \System\Drawing\Imaging\ColorMatrixFlag $mode, \System\Drawing\Imaging\ColorAdjustType $type)
     * @method void SetGamma(float $gamma, \System\Drawing\Imaging\ColorAdjustType $type)
     * @method void SetNoOp(\System\Drawing\Imaging\ColorAdjustType $type)
     * @method void SetOutputChannel(\System\Drawing\Imaging\ColorChannelFlag $flags, \System\Drawing\Imaging\ColorAdjustType $type)
     * @method void SetOutputChannelColorProfile(string $colorProfileFilename, \System\Drawing\Imaging\ColorAdjustType $type)
     * @method void SetRemapTable(array $map, \System\Drawing\Imaging\ColorAdjustType $type)
     * @method void SetThreshold(float $threshold, \System\Drawing\Imaging\ColorAdjustType $type)
     * @method void SetWrapMode(\System\Drawing\Drawing2D\WrapMode $mode, \System\Drawing\Color $color)
     * @method void SetWrapMode(\System\Drawing\Drawing2D\WrapMode $mode, \System\Drawing\Color $color, bool $clamp)
     */
    /**
     * @return void
     */
    public function ClearBrushRemapTable() {}

    /**
     * @return void
     */
    public function ClearColorKey() {}

    /**
     * @return void
     */
    public function ClearColorMatrix() {}

    /**
     * @return void
     */
    public function ClearGamma() {}

    /**
     * @return void
     */
    public function ClearNoOp() {}

    /**
     * @return void
     */
    public function ClearOutputChannel() {}

    /**
     * @return void
     */
    public function ClearOutputChannelColorProfile() {}

    /**
     * @return void
     */
    public function ClearRemapTable() {}

    /**
     * @return void
     */
    public function ClearThreshold() {}

    /**
     * @return \System\Object
     */
    public function Clone() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \System\Drawing\Imaging\ColorPalette $palette
     * @param \System\Drawing\Imaging\ColorAdjustType $type
     * @return void
     */
    public function GetAdjustedPalette($palette, $type) {}

    /**
     * @param array $map
     * @return void
     */
    public function SetBrushRemapTable($map) {}

    /**
     * @param \System\Drawing\Color $colorLow
     * @param \System\Drawing\Color $colorHigh
     * @return void
     */
    public function SetColorKey($colorLow, $colorHigh) {}

    /**
     * @param \System\Drawing\Imaging\ColorMatrix $newColorMatrix
     * @param \System\Drawing\Imaging\ColorMatrix $grayMatrix
     * @return void
     */
    public function SetColorMatrices($newColorMatrix, $grayMatrix) {}

    /**
     * @param \System\Drawing\Imaging\ColorMatrix $newColorMatrix
     * @return void
     */
    public function SetColorMatrix($newColorMatrix) {}

    /**
     * @param float $gamma
     * @return void
     */
    public function SetGamma($gamma) {}

    /**
     * @return void
     */
    public function SetNoOp() {}

    /**
     * @param \System\Drawing\Imaging\ColorChannelFlag $flags
     * @return void
     */
    public function SetOutputChannel($flags) {}

    /**
     * @param string $colorProfileFilename
     * @return void
     */
    public function SetOutputChannelColorProfile($colorProfileFilename) {}

    /**
     * @param array $map
     * @return void
     */
    public function SetRemapTable($map) {}

    /**
     * @param float $threshold
     * @return void
     */
    public function SetThreshold($threshold) {}

    /**
     * @param \System\Drawing\Drawing2D\WrapMode $mode
     * @return void
     */
    public function SetWrapMode($mode) {}

}
