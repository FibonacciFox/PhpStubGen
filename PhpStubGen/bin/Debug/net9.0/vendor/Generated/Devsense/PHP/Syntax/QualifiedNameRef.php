<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.QualifiedNameRef
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a qualified name and its position.
 */
class QualifiedNameRef extends \System\ValueType
{
    /**
     * @var \Devsense\PHP\Text\Span
     * Position of the qualified name.
     */
    public $Span;

    /**
     * @var \Devsense\PHP\Syntax\QualifiedName
     * Qualified name.
     */
    public $QualifiedName;

    /**
     * @var bool
     * Gets value indicating the qualified name is not empty.
     */
    public $HasValue;

    /**
     * @var \Devsense\PHP\Syntax\QualifiedNameRef
     * Empty name.
     */
    public static $Invalid;

    /**
     * Gets  as .
     * @return string
     */
    public function ToString() {}

}
