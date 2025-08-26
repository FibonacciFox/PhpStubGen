<?php
declare(strict_types=1);

namespace System\CodeDom\Compiler;

/**
 * Stub generated from .NET type System.CodeDom.Compiler.CodeCompiler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides an example implementation of the  interface.
 */
abstract class CodeCompiler extends \System\CodeDom\Compiler\CodeGenerator implements \System\CodeDom\Compiler\ICodeCompiler
{
    /**
     * Compiles an assembly from the  tree contained in the specified , using the specified compiler settings.
     * @param \System\CodeDom\Compiler\CompilerParameters $options A  object that indicates the settings for compilation.
     * @param \System\CodeDom\CodeCompileUnit $compilationUnit A  that indicates the code to compile.
     * @return \System\CodeDom\Compiler\CompilerResults A  object that indicates the results of compilation.
     */
    public function CompileAssemblyFromDom($options, $compilationUnit) {}

    /**
     * Compiles an assembly from the source code contained within the specified file, using the specified compiler settings.
     * @param \System\CodeDom\Compiler\CompilerParameters $options A  object that indicates the settings for compilation.
     * @param string $fileName The file name of the file that contains the source code to compile.
     * @return \System\CodeDom\Compiler\CompilerResults A  object that indicates the results of compilation.
     */
    public function CompileAssemblyFromFile($options, $fileName) {}

    /**
     * Compiles an assembly from the specified string containing source code, using the specified compiler settings.
     * @param \System\CodeDom\Compiler\CompilerParameters $options A  object that indicates the settings for compilation.
     * @param string $source The source code to compile.
     * @return \System\CodeDom\Compiler\CompilerResults A  object that indicates the results of compilation.
     */
    public function CompileAssemblyFromSource($options, $source) {}

    /**
     * Compiles an assembly based on the  trees contained in the specified array of  objects, using the specified compiler settings.
     * @param \System\CodeDom\Compiler\CompilerParameters $options A  object that indicates the settings for compilation.
     * @param array $compilationUnits An array of type  that indicates the code to compile.
     * @return \System\CodeDom\Compiler\CompilerResults A  object that indicates the results of compilation.
     */
    public function CompileAssemblyFromDomBatch($options, $compilationUnits) {}

    /**
     * Compiles an assembly from the source code contained within the specified files, using the specified compiler settings.
     * @param \System\CodeDom\Compiler\CompilerParameters $options A  object that indicates the settings for compilation.
     * @param array $fileNames The file names of the files to compile.
     * @return \System\CodeDom\Compiler\CompilerResults A  object that indicates the results of compilation.
     */
    public function CompileAssemblyFromFileBatch($options, $fileNames) {}

    /**
     * Compiles an assembly from the specified array of strings containing source code, using the specified compiler settings.
     * @param \System\CodeDom\Compiler\CompilerParameters $options A  object that indicates the settings for compilation.
     * @param array $sources The source code strings to compile.
     * @return \System\CodeDom\Compiler\CompilerResults A  object that indicates the results of compilation.
     */
    public function CompileAssemblyFromSourceBatch($options, $sources) {}

}
