<?php
declare(strict_types=1);

namespace Devsense\PHP\Ast\DocBlock;

/**
 * Stub generated from .NET type Devsense.PHP.Ast.DocBlock.IDocEntry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A documentary comment entry within .
 */
interface IDocEntry
{
    /**
     * @property \Devsense\PHP\Text\Span $Span The entry position in source code.
     * @property \Devsense\PHP\Ast\DocBlock\IDocEntry $Next The next sibling entry. Can be null if there are no more entries.
     */
    /**
     * Gets the string representation of the entry.
     * @return string
     */
    public function ToString();

}
