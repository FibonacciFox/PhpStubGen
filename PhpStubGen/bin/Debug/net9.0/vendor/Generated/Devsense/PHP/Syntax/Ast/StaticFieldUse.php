<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.StaticFieldUse
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for static field uses.
 */
abstract class StaticFieldUse extends \Devsense\PHP\Syntax\Ast\VariableUse
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     */
    public $IsMemberOf;

    /**
     * @var \Devsense\PHP\Text\Span
     * Position of the field name.
     */
    public $NameSpan;

    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeRef
     */
    public $TargetType;

}
