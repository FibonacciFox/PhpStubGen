<?php
declare(strict_types=1);

namespace System\Reflection\Metadata\Ecma335;

/**
 * Stub generated from .NET type System.Reflection.Metadata.Ecma335.ReturnTypeEncoder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ReturnTypeEncoder extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\BlobBuilder
     */
    public $Builder;

    /**
     * @return \System\Reflection\Metadata\Ecma335\CustomModifiersEncoder
     */
    public function CustomModifiers() {}

    /**
     * @param bool $isByRef
     * @return \System\Reflection\Metadata\Ecma335\SignatureTypeEncoder
     */
    public function Type($isByRef = null) {}

    /**
     * @return void
     */
    public function TypedReference() {}

    /**
     * @return void
     */
    public function Void() {}

}
