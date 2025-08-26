<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Png;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Png.PngTextData
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Stores text data contained in the iTXt, tEXt, and zTXt chunks. Used for conveying textual information associated with the image, like the name of the author, the copyright information, the date, where the image was created, or some other information.
 */
class PngTextData extends \System\ValueType
{
    /**
     * @var string
     * Gets the keyword of this  which indicates the type of information represented by the text string as described in https://www.w3.org/TR/PNG/#11keywords.
     */
    public $Keyword;

    /**
     * @var string
     * Gets the value of this .
     */
    public $Value;

    /**
     * @var string
     * Gets an optional language tag defined in https://www.w3.org/TR/PNG/#2-RFC-3066 indicates the human language used by the translated keyword and the text. If the first word is two or three letters long, it is an ISO language code https://www.w3.org/TR/PNG/#2-ISO-639.
     */
    public $LanguageTag;

    /**
     * @var string
     * Gets an optional translated keyword, should contain a translation of the keyword into the language indicated by the language tag.
     */
    public $TranslatedKeyword;

    /**
     * @method bool Equals(\SixLabors\ImageSharp\Formats\Png\PngTextData $other)
     */
    /**
     * Indicates whether this instance and a specified object are equal.
     * @param \System\Object $obj The object to compare with the current instance.
     * @return bool true if  and this instance are the same type and represent the same value; otherwise, false.
     */
    public function Equals($obj) {}

    /**
     * Returns the hash code for this instance.
     * @return int A 32-bit signed integer that is the hash code for this instance.
     */
    public function GetHashCode() {}

    /**
     * Returns the fully qualified type name of this instance.
     * @return string A  containing a fully qualified type name.
     */
    public function ToString() {}

}
