<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.NameRef
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a variable name and its position.
 */
class NameRef extends \System\ValueType
{
    /**
     * @var \Devsense\PHP\Text\Span
     * Position of the name.
     */
    public $Span;

    /**
     * @var \Devsense\PHP\Syntax\Name
     * Variable name.
     */
    public $Name;

    /**
     * @var bool
     * Gets value indicating the name is not empty.
     */
    public $HasValue;

    /**
     * @var \Devsense\PHP\Syntax\NameRef
     * An empty name.
     */
    public static $Invalid;

    /**
     * Gets  as .
     * @return string
     */
    public function ToString() {}

}
