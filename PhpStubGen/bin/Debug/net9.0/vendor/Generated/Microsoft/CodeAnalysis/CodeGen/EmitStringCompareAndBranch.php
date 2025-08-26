<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\CodeGen;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.CodeGen.SwitchStringJumpTableEmitter.EmitStringCompareAndBranch
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Delegate to emit string compare call and conditional branch based on the compare result.
 */
class EmitStringCompareAndBranch extends \System\MulticastDelegate
{
    /**
     * @param \Microsoft\CodeAnalysis\CodeGen\LocalOrParameter $key
     * @param \Microsoft\CodeAnalysis\ConstantValue $stringConstant
     * @param \System\Object $targetLabel
     * @return void
     */
    public function Invoke($key, $stringConstant, $targetLabel) {}

    /**
     * @param \Microsoft\CodeAnalysis\CodeGen\LocalOrParameter $key
     * @param \Microsoft\CodeAnalysis\ConstantValue $stringConstant
     * @param \System\Object $targetLabel
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($key, $stringConstant, $targetLabel, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
