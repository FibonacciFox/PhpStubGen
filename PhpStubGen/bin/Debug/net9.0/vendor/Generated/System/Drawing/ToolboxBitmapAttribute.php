<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.ToolboxBitmapAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ToolboxBitmapAttribute extends \System\Attribute
{
    /**
     * @method \System\Drawing\Image GetImage(\System\Object $component, bool $large)
     * @method \System\Drawing\Image GetImage(\System\Type $type)
     * @method \System\Drawing\Image GetImage(\System\Type $type, bool $large)
     * @method \System\Drawing\Image GetImage(\System\Type $type, string $imgName, bool $large)
     */
    /**
     * @param \System\Object $value
     * @return bool
     */
    public function Equals($value) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $component
     * @return \System\Drawing\Image
     */
    public function GetImage($component) {}

    /**
     * @param \System\Type $t
     * @param string $imageName
     * @param bool $large
     * @return \System\Drawing\Image
     */
    public static function GetImageFromResource($t, $imageName, $large) {}

}
