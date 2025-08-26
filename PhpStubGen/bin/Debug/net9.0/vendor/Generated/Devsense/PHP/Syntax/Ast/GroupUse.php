<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.GroupUse
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a grouped using.
 */
class GroupUse extends \Devsense\PHP\Syntax\Ast\UseBase
{
    /**
     * @var \Devsense\PHP\Syntax\QualifiedNameRef
     * Group prefix.
     */
    public $Prefix;

    /**
     * @var array
     * Name suffixes.
     */
    public $Uses;

}
