<?php
declare(strict_types=1);

namespace System\Reflection\Metadata\Ecma335;

/**
 * Stub generated from .NET type System.Reflection.Metadata.Ecma335.SignatureTypeEncoder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SignatureTypeEncoder extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\BlobBuilder
     */
    public $Builder;

    /**
     * @return void
     */
    public function Boolean() {}

    /**
     * @return void
     */
    public function Char() {}

    /**
     * @return void
     */
    public function SByte() {}

    /**
     * @return void
     */
    public function Byte() {}

    /**
     * @return void
     */
    public function Int16() {}

    /**
     * @return void
     */
    public function UInt16() {}

    /**
     * @return void
     */
    public function Int32() {}

    /**
     * @return void
     */
    public function UInt32() {}

    /**
     * @return void
     */
    public function Int64() {}

    /**
     * @return void
     */
    public function UInt64() {}

    /**
     * @return void
     */
    public function Single() {}

    /**
     * @return void
     */
    public function Double() {}

    /**
     * @return void
     */
    public function String() {}

    /**
     * @return void
     */
    public function TypedReference() {}

    /**
     * @return void
     */
    public function IntPtr() {}

    /**
     * @return void
     */
    public function UIntPtr() {}

    /**
     * @return void
     */
    public function Object() {}

    /**
     * @param \System\Reflection\Metadata\PrimitiveTypeCode $type
     * @return void
     */
    public function PrimitiveType($type) {}

    /**
     * @param \System\Reflection\Metadata\EntityHandle $type
     * @param bool $isValueType
     * @return void
     */
    public function Type($type, $isValueType) {}

    /**
     * @param \System\Reflection\Metadata\SignatureCallingConvention $convention
     * @param \System\Reflection\Metadata\Ecma335\FunctionPointerAttributes $attributes
     * @param int $genericParameterCount
     * @return \System\Reflection\Metadata\Ecma335\MethodSignatureEncoder
     */
    public function FunctionPointer($convention = null, $attributes = null, $genericParameterCount = null) {}

    /**
     * @param \System\Reflection\Metadata\EntityHandle $genericType
     * @param int $genericArgumentCount
     * @param bool $isValueType
     * @return \System\Reflection\Metadata\Ecma335\GenericTypeArgumentsEncoder
     */
    public function GenericInstantiation($genericType, $genericArgumentCount, $isValueType) {}

    /**
     * @param int $parameterIndex
     * @return void
     */
    public function GenericMethodTypeParameter($parameterIndex) {}

    /**
     * @param int $parameterIndex
     * @return void
     */
    public function GenericTypeParameter($parameterIndex) {}

    /**
     * @return \System\Reflection\Metadata\Ecma335\SignatureTypeEncoder
     */
    public function Pointer() {}

    /**
     * @return void
     */
    public function VoidPointer() {}

    /**
     * @return \System\Reflection\Metadata\Ecma335\SignatureTypeEncoder
     */
    public function SZArray() {}

    /**
     * @return \System\Reflection\Metadata\Ecma335\CustomModifiersEncoder
     */
    public function CustomModifiers() {}

}
