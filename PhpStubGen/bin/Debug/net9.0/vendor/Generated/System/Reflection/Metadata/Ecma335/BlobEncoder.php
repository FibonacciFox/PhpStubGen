<?php
declare(strict_types=1);

namespace System\Reflection\Metadata\Ecma335;

/**
 * Stub generated from .NET type System.Reflection.Metadata.Ecma335.BlobEncoder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BlobEncoder extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\BlobBuilder
     */
    public $Builder;

    /**
     * @return \System\Reflection\Metadata\Ecma335\FieldTypeEncoder
     */
    public function Field() {}

    /**
     * @return \System\Reflection\Metadata\Ecma335\SignatureTypeEncoder
     */
    public function FieldSignature() {}

    /**
     * @param int $genericArgumentCount
     * @return \System\Reflection\Metadata\Ecma335\GenericTypeArgumentsEncoder
     */
    public function MethodSpecificationSignature($genericArgumentCount) {}

    /**
     * @param \System\Reflection\Metadata\SignatureCallingConvention $convention
     * @param int $genericParameterCount
     * @param bool $isInstanceMethod
     * @return \System\Reflection\Metadata\Ecma335\MethodSignatureEncoder
     */
    public function MethodSignature($convention = null, $genericParameterCount = null, $isInstanceMethod = null) {}

    /**
     * @param bool $isInstanceProperty
     * @return \System\Reflection\Metadata\Ecma335\MethodSignatureEncoder
     */
    public function PropertySignature($isInstanceProperty = null) {}

    /**
     * @param int $variableCount
     * @return \System\Reflection\Metadata\Ecma335\LocalVariablesEncoder
     */
    public function LocalVariableSignature($variableCount) {}

    /**
     * @return \System\Reflection\Metadata\Ecma335\SignatureTypeEncoder
     */
    public function TypeSpecificationSignature() {}

    /**
     * @param int $attributeCount
     * @return \System\Reflection\Metadata\Ecma335\PermissionSetEncoder
     */
    public function PermissionSetBlob($attributeCount) {}

    /**
     * @param int $argumentCount
     * @return \System\Reflection\Metadata\Ecma335\NamedArgumentsEncoder
     */
    public function PermissionSetArguments($argumentCount) {}

}
