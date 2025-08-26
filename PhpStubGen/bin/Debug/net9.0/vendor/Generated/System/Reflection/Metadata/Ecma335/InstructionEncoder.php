<?php
declare(strict_types=1);

namespace System\Reflection\Metadata\Ecma335;

/**
 * Stub generated from .NET type System.Reflection.Metadata.Ecma335.InstructionEncoder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class InstructionEncoder extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\BlobBuilder
     */
    public $CodeBuilder;

    /**
     * @var \System\Reflection\Metadata\Ecma335\ControlFlowBuilder
     */
    public $ControlFlowBuilder;

    /**
     * @var int
     */
    public $Offset;

    /**
     * @method void Token(int $token)
     * @method void Call(\System\Reflection\Metadata\MethodDefinitionHandle $methodHandle)
     * @method void Call(\System\Reflection\Metadata\MethodSpecificationHandle $methodHandle)
     * @method void Call(\System\Reflection\Metadata\MemberReferenceHandle $methodHandle)
     */
    /**
     * @param \System\Reflection\Metadata\ILOpCode $code
     * @return void
     */
    public function OpCode($code) {}

    /**
     * @param \System\Reflection\Metadata\EntityHandle $handle
     * @return void
     */
    public function Token($handle) {}

    /**
     * @param \System\Reflection\Metadata\UserStringHandle $handle
     * @return void
     */
    public function LoadString($handle) {}

    /**
     * @param \System\Reflection\Metadata\EntityHandle $methodHandle
     * @return void
     */
    public function Call($methodHandle) {}

    /**
     * @param \System\Reflection\Metadata\StandaloneSignatureHandle $signature
     * @return void
     */
    public function CallIndirect($signature) {}

    /**
     * @param int $value
     * @return void
     */
    public function LoadConstantI4($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function LoadConstantI8($value) {}

    /**
     * @param float $value
     * @return void
     */
    public function LoadConstantR4($value) {}

    /**
     * @param float $value
     * @return void
     */
    public function LoadConstantR8($value) {}

    /**
     * @param int $slotIndex
     * @return void
     */
    public function LoadLocal($slotIndex) {}

    /**
     * @param int $slotIndex
     * @return void
     */
    public function StoreLocal($slotIndex) {}

    /**
     * @param int $slotIndex
     * @return void
     */
    public function LoadLocalAddress($slotIndex) {}

    /**
     * @param int $argumentIndex
     * @return void
     */
    public function LoadArgument($argumentIndex) {}

    /**
     * @param int $argumentIndex
     * @return void
     */
    public function LoadArgumentAddress($argumentIndex) {}

    /**
     * @param int $argumentIndex
     * @return void
     */
    public function StoreArgument($argumentIndex) {}

    /**
     * @return \System\Reflection\Metadata\Ecma335\LabelHandle
     */
    public function DefineLabel() {}

    /**
     * @param \System\Reflection\Metadata\ILOpCode $code
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $label
     * @return void
     */
    public function Branch($code, $label) {}

    /**
     * @param int $branchCount
     * @return \System\Reflection\Metadata\Ecma335\SwitchInstructionEncoder
     */
    public function Switch($branchCount) {}

    /**
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $label
     * @return void
     */
    public function MarkLabel($label) {}

}
