<?php
declare(strict_types=1);

namespace System\CodeDom\Compiler;

/**
 * Stub generated from .NET type System.CodeDom.Compiler.CompilerParameters
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the parameters used to invoke a compiler.
 */
class CompilerParameters
{
    /**
     * @var string
     * Gets or sets the name of the core or standard assembly that contains basic types such as , , or .
     */
    public $CoreAssemblyFileName;

    /**
     * @var bool
     * Gets or sets a value indicating whether to generate an executable.
     */
    public $GenerateExecutable;

    /**
     * @var bool
     * Gets or sets a value indicating whether to generate the output in memory.
     */
    public $GenerateInMemory;

    /**
     * @var \System\Collections\Specialized\StringCollection
     * Gets the assemblies referenced by the current project.
     */
    public $ReferencedAssemblies;

    /**
     * @var string
     * Gets or sets the name of the main class.
     */
    public $MainClass;

    /**
     * @var string
     * Gets or sets the name of the output assembly.
     */
    public $OutputAssembly;

    /**
     * @var \System\CodeDom\Compiler\TempFileCollection
     * Gets or sets the collection that contains the temporary files.
     */
    public $TempFiles;

    /**
     * @var bool
     * Gets or sets a value indicating whether to include debug information in the compiled executable.
     */
    public $IncludeDebugInformation;

    /**
     * @var bool
     * Gets or sets a value indicating whether to treat warnings as errors.
     */
    public $TreatWarningsAsErrors;

    /**
     * @var int
     * Gets or sets the warning level at which the compiler aborts compilation.
     */
    public $WarningLevel;

    /**
     * @var string
     * Gets or sets optional command-line arguments to use when invoking the compiler.
     */
    public $CompilerOptions;

    /**
     * @var string
     * Gets or sets the file name of a Win32 resource file to link into the compiled assembly.
     */
    public $Win32Resource;

    /**
     * @var \System\Collections\Specialized\StringCollection
     * Gets the .NET Framework resource files to include when compiling the assembly output.
     */
    public $EmbeddedResources;

    /**
     * @var \System\Collections\Specialized\StringCollection
     * Gets the .NET Framework resource files that are referenced in the current source.
     */
    public $LinkedResources;

    /**
     * @var \System\IntPtr
     * Gets or sets the user token to use when creating the compiler process.
     */
    public $UserToken;

}
