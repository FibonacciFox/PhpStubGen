<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeCatchClause
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a  exception block of a  statement.
 */
class CodeCatchClause
{
    /**
     * @var string
     * Gets or sets the variable name of the exception that the  clause handles.
     */
    public $LocalName;

    /**
     * @var \System\CodeDom\CodeTypeReference
     * Gets or sets the type of the exception to handle with the catch block.
     */
    public $CatchExceptionType;

    /**
     * @var \System\CodeDom\CodeStatementCollection
     * Gets the statements within the catch block.
     */
    public $Statements;

}
