<?php
declare(strict_types=1);

namespace System\Reflection\Metadata\Ecma335;

/**
 * Stub generated from .NET type System.Reflection.Metadata.Ecma335.MethodBodyStreamEncoder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MethodBodyStreamEncoder extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\BlobBuilder
     */
    public $Builder;

    /**
     * @method \System\Reflection\Metadata\Ecma335\MethodBodyStreamEncoder\MethodBody AddMethodBody(int $codeSize, int $maxStack, int $exceptionRegionCount, bool $hasSmallExceptionRegions, \System\Reflection\Metadata\StandaloneSignatureHandle $localVariablesSignature, \System\Reflection\Metadata\Ecma335\MethodBodyAttributes $attributes)
     * @method \System\Reflection\Metadata\Ecma335\MethodBodyStreamEncoder\MethodBody AddMethodBody(int $codeSize, int $maxStack, int $exceptionRegionCount, bool $hasSmallExceptionRegions, \System\Reflection\Metadata\StandaloneSignatureHandle $localVariablesSignature, \System\Reflection\Metadata\Ecma335\MethodBodyAttributes $attributes, bool $hasDynamicStackAllocation)
     * @method int AddMethodBody(\System\Reflection\Metadata\Ecma335\InstructionEncoder $instructionEncoder, int $maxStack, \System\Reflection\Metadata\StandaloneSignatureHandle $localVariablesSignature, \System\Reflection\Metadata\Ecma335\MethodBodyAttributes $attributes, bool $hasDynamicStackAllocation)
     */
    /**
     * @param \System\Reflection\Metadata\Ecma335\InstructionEncoder $instructionEncoder
     * @param int $maxStack
     * @param \System\Reflection\Metadata\StandaloneSignatureHandle $localVariablesSignature
     * @param \System\Reflection\Metadata\Ecma335\MethodBodyAttributes $attributes
     * @return int
     */
    public function AddMethodBody($instructionEncoder, $maxStack, $localVariablesSignature, $attributes) {}

}
