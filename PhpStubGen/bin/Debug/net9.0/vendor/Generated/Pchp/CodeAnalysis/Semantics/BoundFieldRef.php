<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundFieldRef
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundFieldRef extends \Pchp\CodeAnalysis\Semantics\BoundReferenceExpression implements \Microsoft\CodeAnalysis\Operations\IFieldReferenceOperation
{
    /**
     * @var bool
     */
    public $IsInstanceField;

    /**
     * @var bool
     */
    public $IsStaticField;

    /**
     * @var bool
     */
    public $IsClassConstant;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     * In case of a non static field, gets its instance expression.
     */
    public $Instance;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\IBoundTypeRef
     */
    public $ContainingType;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundVariableName
     */
    public $FieldName;

    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $instance
     * @param \Pchp\CodeAnalysis\Semantics\BoundVariableName $name
     * @return \Pchp\CodeAnalysis\Semantics\BoundFieldRef
     */
    public static function CreateInstanceField($instance, $name) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\IBoundTypeRef $type
     * @param \Pchp\CodeAnalysis\Semantics\BoundVariableName $name
     * @return \Pchp\CodeAnalysis\Semantics\BoundFieldRef
     */
    public static function CreateStaticField($type, $name) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\IBoundTypeRef $type
     * @param \Pchp\CodeAnalysis\Semantics\BoundVariableName $name
     * @return \Pchp\CodeAnalysis\Semantics\BoundFieldRef
     */
    public static function CreateClassConst($type, $name) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $instance
     * @param \Pchp\CodeAnalysis\Semantics\IBoundTypeRef $type
     * @param \Pchp\CodeAnalysis\Semantics\BoundVariableName $name
     * @return \Pchp\CodeAnalysis\Semantics\BoundFieldRef
     */
    public function Update($instance, $type, $name) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @return \Microsoft\CodeAnalysis\IFieldSymbol
     */
    public function get_Field() {}

    /**
     * @return bool
     */
    public function get_IsDeclaration() {}

}
