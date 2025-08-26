<?php
declare(strict_types=1);

namespace System\CodeDom\Compiler;

/**
 * Stub generated from .NET type System.CodeDom.Compiler.CodeParser
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides an empty implementation of the  interface.
 */
abstract class CodeParser implements \System\CodeDom\Compiler\ICodeParser
{
    /**
     * Compiles the specified text stream into a .
     * @param \System\IO\TextReader $codeStream A  that is used to read the code to be parsed.
     * @return \System\CodeDom\CodeCompileUnit A  containing the code model produced from parsing the code.
     */
    public function Parse($codeStream) {}

}
