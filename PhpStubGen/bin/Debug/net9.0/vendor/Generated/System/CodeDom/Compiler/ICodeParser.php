<?php
declare(strict_types=1);

namespace System\CodeDom\Compiler;

/**
 * Stub generated from .NET type System.CodeDom.Compiler.ICodeParser
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines an interface for parsing code into a .
 */
interface ICodeParser
{
    /**
     * When implemented in a derived class, compiles the specified text stream into a .
     * @param \System\IO\TextReader $codeStream A  that can be used to read the code to be compiled.
     * @return \System\CodeDom\CodeCompileUnit A  that contains a representation of the parsed code.
     */
    public function Parse($codeStream);

}
