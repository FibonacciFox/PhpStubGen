<?php
declare(strict_types=1);

namespace Devsense\PHP\Ast\DocBlock;

/**
 * Stub generated from .NET type Devsense.PHP.Ast.DocBlock.IDocBlock
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a PHP Documentary Comment.
 */
interface IDocBlock extends \Devsense\PHP\Syntax\Ast\ILangElement
{
    /**
     * @property \Devsense\PHP\Text\Span $Extent Span where the comment block is applicable. This includes the trailing whitespaces, regular comments, attributes, and other white tokens.
     * @property string $Summary
     * @property \Devsense\PHP\Ast\DocBlock\IDocEntry $Entries Gets entries within the documentary comment, as a linked list.
     */
    /**
     * Gets value indicating the doc block has a non-empty summary text.
     * @return bool
     */
    public function HasSummary();

}
