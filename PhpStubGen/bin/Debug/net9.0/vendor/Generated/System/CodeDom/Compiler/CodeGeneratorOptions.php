<?php
declare(strict_types=1);

namespace System\CodeDom\Compiler;

/**
 * Stub generated from .NET type System.CodeDom.Compiler.CodeGeneratorOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a set of options used by a code generator.
 */
class CodeGeneratorOptions
{
    /**
     * @var string
     * Gets or sets the string to use for indentations.
     */
    public $IndentString;

    /**
     * @var string
     * Gets or sets the style to use for bracing.
     */
    public $BracingStyle;

    /**
     * @var bool
     * Gets or sets a value indicating whether to append an , , or  block, including brackets, at the closing line of each previous  or  block.
     */
    public $ElseOnClosing;

    /**
     * @var bool
     * Gets or sets a value indicating whether to insert blank lines between members.
     */
    public $BlankLinesBetweenMembers;

    /**
     * @var bool
     * Gets or sets a value indicating whether to generate members in the order in which they occur in member collections.
     */
    public $VerbatimOrder;

}
