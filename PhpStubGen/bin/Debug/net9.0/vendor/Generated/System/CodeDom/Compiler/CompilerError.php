<?php
declare(strict_types=1);

namespace System\CodeDom\Compiler;

/**
 * Stub generated from .NET type System.CodeDom.Compiler.CompilerError
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a compiler error or warning.
 */
class CompilerError
{
    /**
     * @var int
     * Gets or sets the line number where the source of the error occurs.
     */
    public $Line;

    /**
     * @var int
     * Gets or sets the column number where the source of the error occurs.
     */
    public $Column;

    /**
     * @var string
     * Gets or sets the error number.
     */
    public $ErrorNumber;

    /**
     * @var string
     * Gets or sets the text of the error message.
     */
    public $ErrorText;

    /**
     * @var bool
     * Gets or sets a value that indicates whether the error is a warning.
     */
    public $IsWarning;

    /**
     * @var string
     * Gets or sets the file name of the source file that contains the code which caused the error.
     */
    public $FileName;

    /**
     * Provides an implementation of Object's  method.
     * @return string A string representation of the compiler error.
     */
    public function ToString() {}

}
