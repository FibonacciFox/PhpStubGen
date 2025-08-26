<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeNamespace
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a namespace declaration.
 */
class CodeNamespace extends \System\CodeDom\CodeObject
{
    /**
     * @var \System\CodeDom\CodeTypeDeclarationCollection
     * Gets the collection of types that the namespace contains.
     */
    public $Types;

    /**
     * @var \System\CodeDom\CodeNamespaceImportCollection
     * Gets the collection of namespace import directives used by the namespace.
     */
    public $Imports;

    /**
     * @var string
     * Gets or sets the name of the namespace.
     */
    public $Name;

    /**
     * @var \System\CodeDom\CodeCommentStatementCollection
     * Gets the comments for the namespace.
     */
    public $Comments;

    /**
     * @var \Pchp\Core\ClrEvent
     * An event that will be raised the first time the  collection is accessed.
     * Use: $hook = $this->PopulateComments->add(callable $callback);
     */
    public $PopulateComments;

    /**
     * @var \Pchp\Core\ClrEvent
     * An event that will be raised the first time the  collection is accessed.
     * Use: $hook = $this->PopulateImports->add(callable $callback);
     */
    public $PopulateImports;

    /**
     * @var \Pchp\Core\ClrEvent
     * An event that will be raised the first time the  collection is accessed.
     * Use: $hook = $this->PopulateTypes->add(callable $callback);
     */
    public $PopulateTypes;

}
