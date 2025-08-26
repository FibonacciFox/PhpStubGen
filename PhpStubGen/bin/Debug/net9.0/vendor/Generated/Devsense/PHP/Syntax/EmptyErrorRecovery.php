<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.EmptyErrorRecovery
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Empty implementation of .
 */
class EmptyErrorRecovery implements \Devsense\PHP\Errors\IErrorRecovery
{
    /**
     * Always fails to recover.
     * @param \Devsense\PHP\Syntax\ILexerState $lexerState Current parser state.
     * @return bool Always False.
     */
    public function TryRecover($lexerState) {}

}
