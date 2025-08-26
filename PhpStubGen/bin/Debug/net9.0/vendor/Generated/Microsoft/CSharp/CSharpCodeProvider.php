<?php
declare(strict_types=1);

namespace Microsoft\CSharp;

/**
 * Stub generated from .NET type Microsoft.CSharp.CSharpCodeProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides access to instances of the C# code generator and code compiler.
 */
class CSharpCodeProvider extends \System\CodeDom\Compiler\CodeDomProvider
{
    /**
     * @var string
     * Gets the file name extension to use when creating source code files.
     */
    public $FileExtension;

    /**
     * Gets an instance of the C# code generator.
     * @return \System\CodeDom\Compiler\ICodeGenerator An instance of the C#  implementation.
     */
    public function CreateGenerator() {}

    /**
     * Gets an instance of the C# code compiler.
     * @return \System\CodeDom\Compiler\ICodeCompiler An instance of the C#  implementation.
     */
    public function CreateCompiler() {}

    /**
     * Gets a  for the specified type of object.
     * @param \System\Type $type The type of object to retrieve a type converter for.
     * @return \System\ComponentModel\TypeConverter A  for the specified type.
     */
    public function GetConverter($type) {}

    /**
     * Generates code for the specified class member using the specified text writer and code generator options.
     * @param \System\CodeDom\CodeTypeMember $member A  to generate code for.
     * @param \System\IO\TextWriter $writer The  to write to.
     * @param \System\CodeDom\Compiler\CodeGeneratorOptions $options The  to use when generating the code.
     * @return void
     */
    public function GenerateCodeFromMember($member, $writer, $options) {}

}
