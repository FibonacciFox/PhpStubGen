<?php
declare(strict_types=1);

namespace Devsense\PHP\Errors;

/**
 * Stub generated from .NET type Devsense.PHP.Errors.IErrorRecovery
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Interface for error recovery used by the .
 */
interface IErrorRecovery
{
    /**
     * Try to recover from the current syntax error (unexpected token). The error recovery is provided with the actual lexer and parsers state, which can be modified. The recovery can modify the state and reprot whether the error was repaired or not.
     * @param \Devsense\PHP\Syntax\ILexerState $lexerState Current lexer state.
     * @return bool True if the error was repaired, False otherwise.
     */
    public function TryRecover($lexerState);

}
