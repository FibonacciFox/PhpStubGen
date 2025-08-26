<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.FontFamily
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class FontFamily
{
    /**
     * @var \Avalonia\Media\FontFamily
     * Represents the default font family
     */
    public static $Default;

    /**
     * @var string
     * Gets the primary family name of the font family.
     */
    public $Name;

    /**
     * @var \Avalonia\Media\Fonts\FamilyNameCollection
     * Gets the family names.
     */
    public $FamilyNames;

    /**
     * @var \Avalonia\Media\Fonts\FontFamilyKey
     * Gets the key for associated assets.
     */
    public $Key;

    /**
     * @method \Avalonia\Media\FontFamily Parse(string $s, \System\Uri $baseUri)
     */
    /**
     * Parses a  string.
     * @param string $s The  string.
     * @return \Avalonia\Media\FontFamily
     */
    public static function Parse($s) {}

    /**
     * Returns a  that represents this instance.
     * @return string A  that represents this instance.
     */
    public function ToString() {}

    /**
     * Returns a hash code for this instance.
     * @return int A hash code for this instance, suitable for use in hashing algorithms and data structures like a hash table.
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

}
