<?php
declare(strict_types=1);

namespace Microsoft\Cci;

/**
 * Stub generated from .NET type Microsoft.Cci.IPlatformInvokeInformation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Information that describes how a method from the underlying Platform is to be invoked.
 */
interface IPlatformInvokeInformation
{
    /**
     * @property string $ModuleName Module providing the method/field.
     * @property string $EntryPointName Name of the method providing the implementation.
     * @property \System\Reflection\MethodImportAttributes $Flags Flags that determine marshalling behavior.
     */
}
