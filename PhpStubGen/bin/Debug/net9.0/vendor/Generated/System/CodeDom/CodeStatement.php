<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the  base class from which all code statements derive.
 */
class CodeStatement extends \System\CodeDom\CodeObject
{
    /**
     * @var \System\CodeDom\CodeLinePragma
     * Gets or sets the line on which the code statement occurs.
     */
    public $LinePragma;

    /**
     * @var \System\CodeDom\CodeDirectiveCollection
     * Gets a  object that contains start directives.
     */
    public $StartDirectives;

    /**
     * @var \System\CodeDom\CodeDirectiveCollection
     * Gets a  object that contains end directives.
     */
    public $EndDirectives;

}
