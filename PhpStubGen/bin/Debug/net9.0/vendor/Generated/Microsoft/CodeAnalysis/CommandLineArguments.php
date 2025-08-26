<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.CommandLineArguments
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The base class for representing command line arguments to a .
 */
abstract class CommandLineArguments
{
    /**
     * @var bool
     * Drop to an interactive loop. If a script is specified in  executes the script first.
     */
    public $InteractiveMode;

    /**
     * @var string
     * Directory used to resolve relative paths stored in the arguments.
     */
    public $BaseDirectory;

    /**
     * @var bool
     * If true, use UTF8 for output.
     */
    public $Utf8Output;

    /**
     * @var string
     * Compilation name or null if not specified.
     */
    public $CompilationName;

    /**
     * @var \Microsoft\CodeAnalysis\Emit\EmitOptions
     * Gets the emit options.
     */
    public $EmitOptions;

    /**
     * @var string
     * Name of the output file or null if not specified.
     */
    public $OutputFileName;

    /**
     * @var string
     * Path of the output ref assembly or null if not specified.
     */
    public $OutputRefFilePath;

    /**
     * @var string
     * Path of the PDB file or null if same as output binary path with .pdb extension.
     */
    public $PdbPath;

    /**
     * @var string
     * Path of the file containing information linking the compilation to source server that stores a snapshot of the source code included in the compilation.
     */
    public $SourceLink;

    /**
     * @var string
     * Absolute path of the .ruleset file or null if not specified.
     */
    public $RuleSetPath;

    /**
     * @var bool
     * True to emit PDB information (to a standalone PDB file or embedded into the PE file).
     */
    public $EmitPdb;

    /**
     * @var string
     * Absolute path of the output directory (could only be null if there is an error reported).
     */
    public $OutputDirectory;

    /**
     * @var string
     * Absolute path of the documentation comment XML file or null if not specified.
     */
    public $DocumentationPath;

    /**
     * @var \Microsoft\CodeAnalysis\ErrorLogOptions
     * Options controlling the generation of a SARIF log file containing compilation or analysis diagnostics, or null if no log file is desired.
     */
    public $ErrorLogOptions;

    /**
     * @var string
     * Options controlling the generation of a SARIF log file containing compilation or analysis diagnostics, or null if no log file is desired.
     */
    public $ErrorLogPath;

    /**
     * @var string
     * An absolute path of the app.config file or null if not specified.
     */
    public $AppConfigPath;

    /**
     * @var bool
     */
    public $ReportAnalyzer;

    /**
     * @var bool
     * If true, prepend the command line header logo during .
     */
    public $DisplayLogo;

    /**
     * @var bool
     * If true, append the command line help during
     */
    public $DisplayHelp;

    /**
     * @var bool
     * If true, append the compiler version during
     */
    public $DisplayVersion;

    /**
     * @var bool
     * If true, prepend the compiler-supported language versions during
     */
    public $DisplayLangVersions;

    /**
     * @var string
     * The path to a Win32 resource.
     */
    public $Win32ResourceFile;

    /**
     * @var string
     * The path to a .ico icon file.
     */
    public $Win32Icon;

    /**
     * @var string
     * The path to a Win32 manifest file to embed into the output portable executable (PE) file.
     */
    public $Win32Manifest;

    /**
     * @var bool
     * If true, do not embed any Win32 manifest, including one specified by  or any default manifest.
     */
    public $NoWin32Manifest;

    /**
     * @var \System\Text\Encoding
     * Encoding to be used for source files or 'null' for autodetect/default.
     */
    public $Encoding;

    /**
     * @var \Microsoft\CodeAnalysis\Text\SourceHashAlgorithm
     * Hash algorithm to use to calculate source file debug checksums and PDB checksum.
     */
    public $ChecksumAlgorithm;

    /**
     * @var string
     * Full path of a log of file paths accessed by the compiler, or null if file logging should be suppressed.
     */
    public $TouchedFilesPath;

    /**
     * @var bool
     * If true, prints the full path of the file containing errors or warnings in diagnostics.
     */
    public $PrintFullPaths;

    /**
     * @var \Microsoft\CodeAnalysis\ParseOptions
     * Options to the .
     */
    public $ParseOptions;

    /**
     * @var \Microsoft\CodeAnalysis\CompilationOptions
     * Options to the .
     */
    public $CompilationOptions;

    /**
     * @var \System\Globalization\CultureInfo
     * Specify the preferred output language name.
     */
    public $PreferredUILang;

    /**
     * @var bool
     * Returns true if the PDB is generated to a PDB file, as opposed to embedded to the output binary and not generated at all.
     */
    public $EmitPdbFile;

    /**
     * Returns a full path of the file that the compiler will generate the assembly to if compilation succeeds.
     * @param string $outputFileName
     * @return string
     */
    public function GetOutputFilePath($outputFileName) {}

    /**
     * Returns a full path of the PDB file that the compiler will generate the debug symbols to if  is true and the compilation succeeds.
     * @param string $outputFileName
     * @return string
     */
    public function GetPdbFilePath($outputFileName) {}

}
