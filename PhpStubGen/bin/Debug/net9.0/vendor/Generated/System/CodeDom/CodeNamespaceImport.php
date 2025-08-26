<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeNamespaceImport
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a namespace import directive that indicates a namespace to use.
 */
class CodeNamespaceImport extends \System\CodeDom\CodeObject
{
    /**
     * @var \System\CodeDom\CodeLinePragma
     * Gets or sets the line and file the statement occurs on.
     */
    public $LinePragma;

    /**
     * @var string
     * Gets or sets the namespace to import.
     */
    public $Namespace;

}
