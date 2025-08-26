<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeTryCatchFinallyStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a  block with any number of  clauses and, optionally, a  block.
 */
class CodeTryCatchFinallyStatement extends \System\CodeDom\CodeStatement
{
    /**
     * @var \System\CodeDom\CodeStatementCollection
     * Gets the statements to try.
     */
    public $TryStatements;

    /**
     * @var \System\CodeDom\CodeCatchClauseCollection
     * Gets the catch clauses to use.
     */
    public $CatchClauses;

    /**
     * @var \System\CodeDom\CodeStatementCollection
     * Gets the finally statements to use.
     */
    public $FinallyStatements;

}
