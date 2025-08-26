<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeMemberMethod
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a declaration for a method of a type.
 */
class CodeMemberMethod extends \System\CodeDom\CodeTypeMember
{
    /**
     * @var \System\CodeDom\CodeTypeReference
     * Gets or sets the data type of the return value of the method.
     */
    public $ReturnType;

    /**
     * @var \System\CodeDom\CodeStatementCollection
     * Gets the statements within the method.
     */
    public $Statements;

    /**
     * @var \System\CodeDom\CodeParameterDeclarationExpressionCollection
     * Gets the parameter declarations for the method.
     */
    public $Parameters;

    /**
     * @var \System\CodeDom\CodeTypeReference
     * Gets or sets the data type of the interface this method, if private, implements a method of, if any.
     */
    public $PrivateImplementationType;

    /**
     * @var \System\CodeDom\CodeTypeReferenceCollection
     * Gets the data types of the interfaces implemented by this method, unless it is a private method implementation, which is indicated by the  property.
     */
    public $ImplementationTypes;

    /**
     * @var \System\CodeDom\CodeAttributeDeclarationCollection
     * Gets the custom attributes of the return type of the method.
     */
    public $ReturnTypeCustomAttributes;

    /**
     * @var \System\CodeDom\CodeTypeParameterCollection
     * Gets the type parameters for the current generic method.
     */
    public $TypeParameters;

    /**
     * @var \Pchp\Core\ClrEvent
     * An event that will be raised the first time the  collection is accessed.
     * Use: $hook = $this->PopulateParameters->add(callable $callback);
     */
    public $PopulateParameters;

    /**
     * @var \Pchp\Core\ClrEvent
     * An event that will be raised the first time the  collection is accessed.
     * Use: $hook = $this->PopulateStatements->add(callable $callback);
     */
    public $PopulateStatements;

    /**
     * @var \Pchp\Core\ClrEvent
     * An event that will be raised the first time the  collection is accessed.
     * Use: $hook = $this->PopulateImplementationTypes->add(callable $callback);
     */
    public $PopulateImplementationTypes;

}
