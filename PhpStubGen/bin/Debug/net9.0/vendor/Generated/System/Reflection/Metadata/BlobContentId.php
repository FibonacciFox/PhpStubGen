<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.BlobContentId
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BlobContentId extends \System\ValueType
{
    /**
     * @var \System\Guid
     */
    public $Guid;

    /**
     * @var int
     */
    public $Stamp;

    /**
     * @var bool
     */
    public $IsDefault;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param array $hashCode
     * @return \System\Reflection\Metadata\BlobContentId
     */
    public static function FromHash($hashCode) {}

    /**
     * @param \System\Reflection\Metadata\BlobContentId $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
