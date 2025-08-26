<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.ISourceTokenProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Providing set of tokens from source code.
 */
interface ISourceTokenProvider
{
    /**
     * Gets set of tokens matching given predicate at given span.
     * @param \Devsense\PHP\Text\Span $span Span.
     * @param \Devsense\PHP\Syntax\Tokens $predicate Token to find at given span.
     * @param \Devsense\PHP\Syntax\ISourceToken $default Default token to be returned if tokens are not available at given span.
     * @return \Devsense\PHP\Syntax\ISourceToken Set of tokens matching given predicate. Gets  in case tokens are not available at given span.
     */
    public function GetTokenAt($span, $predicate, $default);

    /**
     * Gets the text represented by the token.
     * @param \Devsense\PHP\Syntax\ISourceToken $token Token.
     * @param string $default Default text returned, when the token is null, or has an invalid position
     * @return string Token text.
     */
    public function GetTokenText($token, $default);

}
