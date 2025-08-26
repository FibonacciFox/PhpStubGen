<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeFieldReferenceExpression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a reference to a field.
 */
class CodeFieldReferenceExpression extends \System\CodeDom\CodeExpression
{
    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the object that contains the field to reference.
     */
    public $TargetObject;

    /**
     * @var string
     * Gets or sets the name of the field to reference.
     */
    public $FieldName;

}
