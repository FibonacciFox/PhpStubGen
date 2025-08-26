<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeSnippetCompileUnit
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a literal code fragment that can be compiled.
 */
class CodeSnippetCompileUnit extends \System\CodeDom\CodeCompileUnit
{
    /**
     * @var string
     * Gets or sets the literal code fragment to represent.
     */
    public $Value;

    /**
     * @var \System\CodeDom\CodeLinePragma
     * Gets or sets the line and file information about where the code is located in a source code document.
     */
    public $LinePragma;

}
