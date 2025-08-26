<?php
declare(strict_types=1);

namespace System\CodeDom\Compiler;

/**
 * Stub generated from .NET type System.CodeDom.Compiler.CompilerResults
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the results of compilation that are returned from a compiler.
 */
class CompilerResults
{
    /**
     * @var \System\CodeDom\Compiler\TempFileCollection
     * Gets or sets the temporary file collection to use.
     */
    public $TempFiles;

    /**
     * @var \System\Reflection\Assembly
     * Gets or sets the compiled assembly.
     */
    public $CompiledAssembly;

    /**
     * @var \System\CodeDom\Compiler\CompilerErrorCollection
     * Gets the collection of compiler errors and warnings.
     */
    public $Errors;

    /**
     * @var \System\Collections\Specialized\StringCollection
     * Gets the compiler output messages.
     */
    public $Output;

    /**
     * @var string
     * Gets or sets the path of the compiled assembly.
     */
    public $PathToAssembly;

    /**
     * @var int
     * Gets or sets the compiler's return value.
     */
    public $NativeCompilerReturnValue;

}
