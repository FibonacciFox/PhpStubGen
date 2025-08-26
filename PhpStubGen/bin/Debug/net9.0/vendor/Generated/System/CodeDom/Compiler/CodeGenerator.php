<?php
declare(strict_types=1);

namespace System\CodeDom\Compiler;

/**
 * Stub generated from .NET type System.CodeDom.Compiler.CodeGenerator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides an example implementation of the  interface. This class is abstract.
 */
abstract class CodeGenerator implements \System\CodeDom\Compiler\ICodeGenerator
{
    /**
     * Generates code for the specified class member using the specified text writer and code generator options.
     * @param \System\CodeDom\CodeTypeMember $member The class member to generate code for.
     * @param \System\IO\TextWriter $writer The text writer to output code to.
     * @param \System\CodeDom\Compiler\CodeGeneratorOptions $options The options to use when generating the code.
     * @return void
     */
    public function GenerateCodeFromMember($member, $writer, $options) {}

    /**
     * Gets a value indicating whether the specified string is a valid identifier.
     * @param string $value The string to test for validity.
     * @return bool if the specified string is a valid identifier; otherwise, .
     */
    public static function IsValidLanguageIndependentIdentifier($value) {}

    /**
     * Attempts to validate each identifier field contained in the specified  or  tree.
     * @param \System\CodeDom\CodeObject $e An object to test for invalid identifiers.
     * @return void
     */
    public static function ValidateIdentifiers($e) {}

    /**
     * Gets a value that indicates whether the specified value is a valid identifier for the current language.
     * @param string $value The value to test for being a valid identifier.
     * @return bool if the  parameter is a valid identifier; otherwise, .
     */
    public function IsValidIdentifier($value) {}

    /**
     * Throws an exception if the specified value is not a valid identifier.
     * @param string $value The identifier to validate.
     * @return void
     */
    public function ValidateIdentifier($value) {}

    /**
     * Creates an escaped identifier for the specified value.
     * @param string $value The string to create an escaped identifier for.
     * @return string The escaped identifier for the value.
     */
    public function CreateEscapedIdentifier($value) {}

    /**
     * Creates a valid identifier for the specified value.
     * @param string $value The string to generate a valid identifier for.
     * @return string A valid identifier for the specified value.
     */
    public function CreateValidIdentifier($value) {}

    /**
     * Gets the type indicated by the specified .
     * @param \System\CodeDom\CodeTypeReference $type A  that indicates the type to return.
     * @return string A text representation of the specified type for the language this code generator is designed to generate code in. For example, in Visual Basic, passing in type System.Int32 will return "Integer".
     */
    public function GetTypeOutput($type) {}

    /**
     * Gets a value indicating whether the generator provides support for the language features represented by the specified  object.
     * @param \System\CodeDom\Compiler\GeneratorSupport $supports The capabilities to test the generator for.
     * @return bool if the specified capabilities are supported; otherwise, .
     */
    public function Supports($supports) {}

    /**
     * Generates code for the specified Code Document Object Model (CodeDOM) expression and outputs it to the specified text writer.
     * @param \System\CodeDom\CodeExpression $e A  that indicates the expression to generate code for.
     * @param \System\IO\TextWriter $w The  to output code to.
     * @param \System\CodeDom\Compiler\CodeGeneratorOptions $o A  that indicates the options to use for generating code.
     * @return void
     */
    public function GenerateCodeFromExpression($e, $w, $o) {}

    /**
     * Generates code for the specified Code Document Object Model (CodeDOM) statement and outputs it to the specified text writer using the specified options.
     * @param \System\CodeDom\CodeStatement $e A  containing the CodeDOM elements to translate.
     * @param \System\IO\TextWriter $w The  to output code to.
     * @param \System\CodeDom\Compiler\CodeGeneratorOptions $o A  that indicates the options to use for generating code.
     * @return void
     */
    public function GenerateCodeFromStatement($e, $w, $o) {}

    /**
     * Generates code for the specified Code Document Object Model (CodeDOM) namespace and outputs it to the specified text writer using the specified options.
     * @param \System\CodeDom\CodeNamespace $e A  that indicates the namespace to generate code for.
     * @param \System\IO\TextWriter $w The  to output code to.
     * @param \System\CodeDom\Compiler\CodeGeneratorOptions $o A  that indicates the options to use for generating code.
     * @return void
     */
    public function GenerateCodeFromNamespace($e, $w, $o) {}

    /**
     * Generates code for the specified Code Document Object Model (CodeDOM) compilation unit and outputs it to the specified text writer using the specified options.
     * @param \System\CodeDom\CodeCompileUnit $e A  to generate code for.
     * @param \System\IO\TextWriter $w The  to output code to.
     * @param \System\CodeDom\Compiler\CodeGeneratorOptions $o A  that indicates the options to use for generating code.
     * @return void
     */
    public function GenerateCodeFromCompileUnit($e, $w, $o) {}

    /**
     * Generates code for the specified Code Document Object Model (CodeDOM) type declaration and outputs it to the specified text writer using the specified options.
     * @param \System\CodeDom\CodeTypeDeclaration $e A  that indicates the type to generate code for.
     * @param \System\IO\TextWriter $w The  to output code to.
     * @param \System\CodeDom\Compiler\CodeGeneratorOptions $o A  that indicates the options to use for generating code.
     * @return void
     */
    public function GenerateCodeFromType($e, $w, $o) {}

}
