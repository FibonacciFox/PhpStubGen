<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.DllImportData
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Information that describes how a method from the underlying Platform is to be invoked.
 */
class DllImportData implements \Microsoft\Cci\IPlatformInvokeInformation
{
    /**
     * @var string
     * Module name. Null if value specified in the attribute is not valid.
     */
    public $ModuleName;

    /**
     * @var string
     * Name of the native entry point or null if not specified (the effective name is the same as the name of the target method).
     */
    public $EntryPointName;

    /**
     * @var bool
     * Controls whether the  field causes the common language runtime to search an unmanaged DLL for entry-point names other than the one specified.
     */
    public $ExactSpelling;

    /**
     * @var \System\Runtime\InteropServices\CharSet
     * Indicates how to marshal string parameters and controls name mangling.
     */
    public $CharacterSet;

    /**
     * @var bool
     * Indicates whether the callee calls the SetLastError Win32 API function before returning from the attributed method.
     */
    public $SetLastError;

    /**
     * @var \System\Runtime\InteropServices\CallingConvention
     * Indicates the calling convention of an entry point.
     */
    public $CallingConvention;

    /**
     * @return string
     */
    public function get_ModuleName() {}

    /**
     * @return string
     */
    public function get_EntryPointName() {}

    /**
     * @return \System\Reflection\MethodImportAttributes
     */
    public function get_Flags() {}

}
