<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.SimpleUse
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a simple alias within use statement in form QNAME as NAME or just QNAME.
 */
class SimpleUse extends \Devsense\PHP\Syntax\Ast\UseBase
{
    /**
     * @var \Devsense\PHP\Text\Span
     * Span of , can be invalid.
     */
    public $AliasSpan;

    /**
     * @var \Devsense\PHP\Text\Span
     * Span of associated qualified name.
     */
    public $NameSpan;

    /**
     * @var \Devsense\PHP\Syntax\Alias
     * The alias name.
     */
    public $Alias;

    /**
     * @var \Devsense\PHP\Syntax\QualifiedName
     * The qualified name.
     */
    public $QualifiedName;

    /**
     * @var bool
     * Indicates if the alias is defined by the user (using the 'as' keyword) or derived from the name by the parser.
     */
    public $HasSeparateAlias;

}
