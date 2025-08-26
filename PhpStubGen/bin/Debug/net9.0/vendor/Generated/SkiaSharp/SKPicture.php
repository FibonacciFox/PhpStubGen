<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKPicture
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Recorded drawing operations made to a  to be played back at a later time.
 */
class SKPicture extends \SkiaSharp\SKObject implements \SkiaSharp\ISKReferenceCounted
{
    /**
     * @var int
     * Gets the non-zero value unique among all pictures.
     */
    public $UniqueId;

    /**
     * @var \SkiaSharp\SKRect
     * Gets the culling rectangle for this picture.
     */
    public $CullRect;

    /**
     * @method void Serialize(\System\IO\Stream $stream)
     * @method void Serialize(\SkiaSharp\SKWStream $stream)
     * @method \SkiaSharp\SKShader ToShader(\SkiaSharp\SKShaderTileMode $tmx, \SkiaSharp\SKShaderTileMode $tmy)
     * @method \SkiaSharp\SKShader ToShader(\SkiaSharp\SKShaderTileMode $tmx, \SkiaSharp\SKShaderTileMode $tmy, \SkiaSharp\SKRect $tile)
     * @method \SkiaSharp\SKShader ToShader(\SkiaSharp\SKShaderTileMode $tmx, \SkiaSharp\SKShaderTileMode $tmy, \SkiaSharp\SKMatrix $localMatrix, \SkiaSharp\SKRect $tile)
     * @method \SkiaSharp\SKPicture Deserialize(\System\IntPtr $data, int $length)
     * @method \SkiaSharp\SKPicture Deserialize(\System\IO\Stream $stream)
     * @method \SkiaSharp\SKPicture Deserialize(\SkiaSharp\SKStream $stream)
     */
    /**
     * To be added.
     * @return \SkiaSharp\SKData To be added.
     */
    public function Serialize() {}

    /**
     * To be added.
     * @return \SkiaSharp\SKShader To be added.
     */
    public function ToShader() {}

    /**
     * To be added.
     * @param \SkiaSharp\SKData $data To be added.
     * @return \SkiaSharp\SKPicture To be added.
     */
    public static function Deserialize($data) {}

    /**
     * @return \System\IntPtr
     */
    public function get_Handle() {}

}
