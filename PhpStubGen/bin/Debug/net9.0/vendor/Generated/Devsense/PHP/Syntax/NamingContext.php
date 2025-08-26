<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.NamingContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class NamingContext
{
    /**
     * Add an alias into the .
     * @param \Devsense\PHP\Syntax\Name $alias Alias name.
     * @param \Devsense\PHP\Syntax\QualifiedName $qualifiedName Aliased namespace. Not starting with .
     * @return bool
     */
    public function AddAlias($alias, $qualifiedName) {}

    /**
     * Adds a function alias into the context.
     * @param \Devsense\PHP\Syntax\Name $alias
     * @param \Devsense\PHP\Syntax\QualifiedName $qname
     * @return bool
     */
    public function AddFunctionAlias($alias, $qname) {}

    /**
     * Adds a constant into the context.
     * @param \Devsense\PHP\Syntax\Name $alias
     * @param \Devsense\PHP\Syntax\QualifiedName $qname
     * @return bool
     */
    public function AddConstantAlias($alias, $qname) {}

}
