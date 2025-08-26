<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\CodeGen;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.CodeGen.IPlace
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Lightweight abstraction over a native storage supported by storage places with address.
 */
interface IPlace
{
    /**
     * @property \Pchp\CodeAnalysis\Symbols\TypeSymbol $Type Gets the type of place.
     * @property bool $HasAddress Gets whether the place has an address.
     */
    /**
     * Emits code that loads the value from this storage place.
     * @param \Microsoft\CodeAnalysis\CodeGen\ILBuilder $il The  to emit the code to.
     * @return \Pchp\CodeAnalysis\Symbols\TypeSymbol
     */
    public function EmitLoad($il);

    /**
     * Emits preparation code for storing a value into the place. Must be call before loading a value and calling .
     * @param \Microsoft\CodeAnalysis\CodeGen\ILBuilder $il The  to emit the code to.
     * @return void
     */
    public function EmitStorePrepare($il);

    /**
     * Emits code that stores a value to this storage place.
     * @param \Microsoft\CodeAnalysis\CodeGen\ILBuilder $il The  to emit the code to.
     * @return void
     */
    public function EmitStore($il);

    /**
     * Emits code that loads address of this storage place.
     * @param \Microsoft\CodeAnalysis\CodeGen\ILBuilder $il The  to emit the code to.
     * @return void
     */
    public function EmitLoadAddress($il);

}
