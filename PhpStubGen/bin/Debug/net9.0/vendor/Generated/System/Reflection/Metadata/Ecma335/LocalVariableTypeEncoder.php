<?php
declare(strict_types=1);

namespace System\Reflection\Metadata\Ecma335;

/**
 * Stub generated from .NET type System.Reflection.Metadata.Ecma335.LocalVariableTypeEncoder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class LocalVariableTypeEncoder extends \System\ValueType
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
     * @param bool $isPinned
     * @return \System\Reflection\Metadata\Ecma335\SignatureTypeEncoder
     */
    public function Type($isByRef = null, $isPinned = null) {}

    /**
     * @return void
     */
    public function TypedReference() {}

}
