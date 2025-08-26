<?php
declare(strict_types=1);

namespace System\CodeDom\Compiler;

/**
 * Stub generated from .NET type System.CodeDom.Compiler.CodeDomProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a base class for  implementations. This class is abstract.
 */
abstract class CodeDomProvider extends \System\ComponentModel\Component
{
    /**
     * @var string
     * Gets the default file name extension to use for source code files in the current language.
     */
    public $FileExtension;

    /**
     * @var \System\CodeDom\Compiler\LanguageOptions
     * Gets a language features identifier.
     */
    public $LanguageOptions;

    /**
     * @method \System\CodeDom\Compiler\ICodeGenerator CreateGenerator(\System\IO\TextWriter $output)
     * @method \System\CodeDom\Compiler\ICodeGenerator CreateGenerator(string $fileName)
     */
    /**
     * Gets a  instance for the specified language.
     * @param string $language The language name.
     * @return \System\CodeDom\Compiler\CodeDomProvider A CodeDOM provider that is implemented for the specified language name.
     */
    public static function CreateProvider($language) {}

    /**
     * Returns a language name associated with the specified file name extension, as configured in the  compiler configuration section.
     * @param string $extension A file name extension.
     * @return string A language name associated with the file name extension, as configured in the  compiler configuration settings.
     */
    public static function GetLanguageFromExtension($extension) {}

    /**
     * Tests whether a language has a  implementation configured on the computer.
     * @param string $language The language name.
     * @return bool if a  implementation is configured for the specified language; otherwise, .
     */
    public static function IsDefinedLanguage($language) {}

    /**
     * Tests whether a file name extension has an associated  implementation configured on the computer.
     * @param string $extension A file name extension.
     * @return bool if a  implementation is configured for the specified file name extension; otherwise, .
     */
    public static function IsDefinedExtension($extension) {}

    /**
     * Returns the language provider and compiler configuration settings for the specified language.
     * @param string $language A language name.
     * @return \System\CodeDom\Compiler\CompilerInfo A  object populated with settings of the configured  implementation.
     */
    public static function GetCompilerInfo($language) {}

    /**
     * Returns the language provider and compiler configuration settings for this computer.
     * @return array An array of type  representing the settings of all configured  implementations.
     */
    public static function GetAllCompilerInfo() {}

    /**
     * When overridden in a derived class, creates a new code generator.
     * @return \System\CodeDom\Compiler\ICodeGenerator An  that can be used to generate  based source code representations.
     */
    public function CreateGenerator() {}

    /**
     * When overridden in a derived class, creates a new code compiler.
     * @return \System\CodeDom\Compiler\ICodeCompiler An  that can be used for compilation of  based source code representations.
     */
    public function CreateCompiler() {}

    /**
     * When overridden in a derived class, creates a new code parser.
     * @return \System\CodeDom\Compiler\ICodeParser An  that can be used to parse source code. The base implementation always returns .
     */
    public function CreateParser() {}

    /**
     * Gets a  for the specified data type.
     * @param \System\Type $type The type of object to retrieve a type converter for.
     * @return \System\ComponentModel\TypeConverter A  for the specified type, or  if a  for the specified type cannot be found.
     */
    public function GetConverter($type) {}

    /**
     * Compiles an assembly based on the  trees contained in the specified array of  objects, using the specified compiler settings.
     * @param \System\CodeDom\Compiler\CompilerParameters $options A  object that indicates the settings for the compilation.
     * @param array $compilationUnits An array of type  that indicates the code to compile.
     * @return \System\CodeDom\Compiler\CompilerResults A  object that indicates the results of the compilation.
     */
    public function CompileAssemblyFromDom($options, $compilationUnits) {}

    /**
     * Compiles an assembly from the source code contained in the specified files, using the specified compiler settings.
     * @param \System\CodeDom\Compiler\CompilerParameters $options A  object that indicates the settings for the compilation.
     * @param array $fileNames An array of the names of the files to compile.
     * @return \System\CodeDom\Compiler\CompilerResults A  object that indicates the results of compilation.
     */
    public function CompileAssemblyFromFile($options, $fileNames) {}

    /**
     * Compiles an assembly from the specified array of strings containing source code, using the specified compiler settings.
     * @param \System\CodeDom\Compiler\CompilerParameters $options A  object that indicates the compiler settings for this compilation.
     * @param array $sources An array of source code strings to compile.
     * @return \System\CodeDom\Compiler\CompilerResults A  object that indicates the results of compilation.
     */
    public function CompileAssemblyFromSource($options, $sources) {}

    /**
     * Returns a value that indicates whether the specified value is a valid identifier for the current language.
     * @param string $value The value to verify as a valid identifier.
     * @return bool if the  parameter is a valid identifier; otherwise, .
     */
    public function IsValidIdentifier($value) {}

    /**
     * Creates an escaped identifier for the specified value.
     * @param string $value The string for which to create an escaped identifier.
     * @return string The escaped identifier for the value.
     */
    public function CreateEscapedIdentifier($value) {}

    /**
     * Creates a valid identifier for the specified value.
     * @param string $value The string for which to generate a valid identifier.
     * @return string A valid identifier for the specified value.
     */
    public function CreateValidIdentifier($value) {}

    /**
     * Gets the type indicated by the specified .
     * @param \System\CodeDom\CodeTypeReference $type A  that indicates the type to return.
     * @return string A text representation of the specified type, formatted for the language in which code is generated by this code generator. In Visual Basic, for example, passing in a  for the  type will return "Integer".
     */
    public function GetTypeOutput($type) {}

    /**
     * Returns a value indicating whether the specified code generation support is provided.
     * @param \System\CodeDom\Compiler\GeneratorSupport $generatorSupport A  object that indicates the type of code generation support to verify.
     * @return bool if the specified code generation support is provided; otherwise, .
     */
    public function Supports($generatorSupport) {}

    /**
     * Generates code for the specified Code Document Object Model (CodeDOM) expression and sends it to the specified text writer, using the specified options.
     * @param \System\CodeDom\CodeExpression $expression A  object that indicates the expression for which to generate code.
     * @param \System\IO\TextWriter $writer The  to which output code is sent.
     * @param \System\CodeDom\Compiler\CodeGeneratorOptions $options A  that indicates the options to use for generating code.
     * @return void
     */
    public function GenerateCodeFromExpression($expression, $writer, $options) {}

    /**
     * Generates code for the specified Code Document Object Model (CodeDOM) statement and sends it to the specified text writer, using the specified options.
     * @param \System\CodeDom\CodeStatement $statement A  containing the CodeDOM elements for which to generate code.
     * @param \System\IO\TextWriter $writer The  to which output code is sent.
     * @param \System\CodeDom\Compiler\CodeGeneratorOptions $options A  that indicates the options to use for generating code.
     * @return void
     */
    public function GenerateCodeFromStatement($statement, $writer, $options) {}

    /**
     * Generates code for the specified Code Document Object Model (CodeDOM) namespace and sends it to the specified text writer, using the specified options.
     * @param \System\CodeDom\CodeNamespace $codeNamespace A  object that indicates the namespace for which to generate code.
     * @param \System\IO\TextWriter $writer The  to which output code is sent.
     * @param \System\CodeDom\Compiler\CodeGeneratorOptions $options A  that indicates the options to use for generating code.
     * @return void
     */
    public function GenerateCodeFromNamespace($codeNamespace, $writer, $options) {}

    /**
     * Generates code for the specified Code Document Object Model (CodeDOM) compilation unit and sends it to the specified text writer, using the specified options.
     * @param \System\CodeDom\CodeCompileUnit $compileUnit A  for which to generate code.
     * @param \System\IO\TextWriter $writer The  to which the output code is sent.
     * @param \System\CodeDom\Compiler\CodeGeneratorOptions $options A  that indicates the options to use for generating code.
     * @return void
     */
    public function GenerateCodeFromCompileUnit($compileUnit, $writer, $options) {}

    /**
     * Generates code for the specified Code Document Object Model (CodeDOM) type declaration and sends it to the specified text writer, using the specified options.
     * @param \System\CodeDom\CodeTypeDeclaration $codeType A  object that indicates the type for which to generate code.
     * @param \System\IO\TextWriter $writer The  to which output code is sent.
     * @param \System\CodeDom\Compiler\CodeGeneratorOptions $options A  that indicates the options to use for generating code.
     * @return void
     */
    public function GenerateCodeFromType($codeType, $writer, $options) {}

    /**
     * Generates code for the specified Code Document Object Model (CodeDOM) member declaration and sends it to the specified text writer, using the specified options.
     * @param \System\CodeDom\CodeTypeMember $member A  object that indicates the member for which to generate code.
     * @param \System\IO\TextWriter $writer The  to which output code is sent.
     * @param \System\CodeDom\Compiler\CodeGeneratorOptions $options A  that indicates the options to use for generating code.
     * @return void
     */
    public function GenerateCodeFromMember($member, $writer, $options) {}

    /**
     * Compiles the code read from the specified text stream into a .
     * @param \System\IO\TextReader $codeStream A  object that is used to read the code to be parsed.
     * @return \System\CodeDom\CodeCompileUnit A  that contains a representation of the parsed code.
     */
    public function Parse($codeStream) {}

}
