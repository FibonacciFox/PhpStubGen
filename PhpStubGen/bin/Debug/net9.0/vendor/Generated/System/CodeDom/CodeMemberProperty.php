<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeMemberProperty
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a declaration for a property of a type.
 */
class CodeMemberProperty extends \System\CodeDom\CodeTypeMember
{
    /**
     * @var \System\CodeDom\CodeTypeReference
     * Gets or sets the data type of the interface, if any, this property, if private, implements.
     */
    public $PrivateImplementationType;

    /**
     * @var \System\CodeDom\CodeTypeReferenceCollection
     * Gets the data types of any interfaces that the property implements.
     */
    public $ImplementationTypes;

    /**
     * @var \System\CodeDom\CodeTypeReference
     * Gets or sets the data type of the property.
     */
    public $Type;

    /**
     * @var bool
     * Gets or sets a value indicating whether the property has a  method accessor.
     */
    public $HasGet;

    /**
     * @var bool
     * Gets or sets a value indicating whether the property has a  method accessor.
     */
    public $HasSet;

    /**
     * @var \System\CodeDom\CodeStatementCollection
     * Gets the collection of  statements for the property.
     */
    public $GetStatements;

    /**
     * @var \System\CodeDom\CodeStatementCollection
     * Gets the collection of  statements for the property.
     */
    public $SetStatements;

    /**
     * @var \System\CodeDom\CodeParameterDeclarationExpressionCollection
     * Gets the collection of declaration expressions for the property.
     */
    public $Parameters;

}
