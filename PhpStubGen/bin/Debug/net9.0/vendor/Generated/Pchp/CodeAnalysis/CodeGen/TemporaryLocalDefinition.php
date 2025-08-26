<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\CodeGen;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.CodeGen.CodeGenerator.TemporaryLocalDefinition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Definition of a temporary local variable. The variable can be a local variable or a special temporary local variable living in array.
 */
class TemporaryLocalDefinition implements \Pchp\CodeAnalysis\CodeGen\IPlace, \System\IDisposable
{
    /**
     * @var bool
     */
    public $IsValid;

    /**
     * @var \Pchp\CodeAnalysis\Symbols\TypeSymbol
     */
    public $Type;

    /**
     * @var bool
     */
    public $HasAddress;

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \Microsoft\CodeAnalysis\CodeGen\ILBuilder $il
     * @return \Pchp\CodeAnalysis\Symbols\TypeSymbol
     */
    public function EmitLoad($il) {}

    /**
     * Stores the value from top of the stack into this temporary local variable.
     * @return void
     */
    public function EmitStore() {}

    /**
     * @param \Microsoft\CodeAnalysis\CodeGen\ILBuilder $il
     * @return void
     */
    public function EmitLoadAddress($il) {}

    /**
     * @return \Pchp\CodeAnalysis\Symbols\TypeSymbol
     */
    public function get_Type() {}

    /**
     * Emits preparation code for storing a value into the place. Must be call before loading a value and calling .
     * @param \Microsoft\CodeAnalysis\CodeGen\ILBuilder $il The  to emit the code to.
     * @return void
     */
    public function EmitStorePrepare($il) {}

    /**
     * @return bool
     */
    public function get_HasAddress() {}

}
