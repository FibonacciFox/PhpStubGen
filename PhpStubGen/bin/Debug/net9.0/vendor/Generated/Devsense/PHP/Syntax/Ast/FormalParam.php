<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.FormalParam
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a formal parameter definition.
 */
class FormalParam extends \Devsense\PHP\Syntax\Ast\LangElement
{
    /**
     * @var \Devsense\PHP\Syntax\VariableNameRef
     * Name of the argument.
     */
    public $Name;

    /**
     * @var bool
     * Whether the parameter is &-modified.
     */
    public $PassedByRef;

    /**
     * @var bool
     * Whether the parameter is an out-parameter. Set by applying the [Out] attribute.
     */
    public $IsOut;

    /**
     * @var bool
     * Gets value indicating whether the parameter is variadic and so passed parameters will be packed into the array as passed as one parameter.
     */
    public $IsVariadic;

    /**
     * @var bool
     * Gets value indicating the parameter is a constructor property (PHP8).
     */
    public $IsConstructorProperty;

    /**
     * @var \Devsense\PHP\Syntax\PhpMemberAttributes
     * In case the parameter is , gets the member visibility.
     */
    public $ConstructorPropertyFlags;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Initial value expression. Can be null.
     */
    public $InitValue;

    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeRef
     * Either  or null.
     */
    public $TypeHint;

    /**
     * @var array
     * In case of constructor property with property hooks, gets list of hooks.
     */
    public $PropertyHooks;

    /**
     * @method \Devsense\PHP\Syntax\Ast\FormalParam Create(\Devsense\PHP\Text\Span $span, \Devsense\PHP\Syntax\VariableNameRef $name, \Devsense\PHP\Syntax\Ast\TypeRef $typeHint, \Devsense\PHP\Syntax\Ast\FormalParam\Flags $flags, \Devsense\PHP\Syntax\Ast\Expression $initValue, \Devsense\PHP\Syntax\PhpMemberAttributes $constructorPropertyVisibility, array $property_hooks)
     */
    /**
     * @param \Devsense\PHP\Syntax\VariableNameRef $name
     * @return \Devsense\PHP\Syntax\Ast\FormalParam
     */
    public static function Create($name) {}

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
