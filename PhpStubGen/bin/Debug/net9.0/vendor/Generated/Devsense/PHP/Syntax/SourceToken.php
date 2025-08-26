<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.SourceToken
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * immutable implementation.
 */
class SourceToken implements \Devsense\PHP\Syntax\ISourceToken
{
    /**
     * @var \Devsense\PHP\Syntax\Tokens
     */
    public $Token;

    /**
     * @var \Devsense\PHP\Text\Span
     */
    public $Span;

    /**
     * @return \Devsense\PHP\Syntax\Tokens
     */
    public function get_Token() {}

    /**
     * @return \Devsense\PHP\Text\Span
     */
    public function get_Span() {}

}
