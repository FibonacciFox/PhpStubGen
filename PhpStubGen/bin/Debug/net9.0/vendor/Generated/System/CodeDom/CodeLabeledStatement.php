<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeLabeledStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a labeled statement or a stand-alone label.
 */
class CodeLabeledStatement extends \System\CodeDom\CodeStatement
{
    /**
     * @var string
     * Gets or sets the name of the label.
     */
    public $Label;

    /**
     * @var \System\CodeDom\CodeStatement
     * Gets or sets the optional associated statement.
     */
    public $Statement;

}
