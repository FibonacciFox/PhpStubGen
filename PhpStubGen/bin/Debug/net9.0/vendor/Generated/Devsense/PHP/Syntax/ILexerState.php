<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.ILexerState
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Lexer state that can be modified by an implementation of the . The state is created from the lexers current state and modified by the error recovery. It is then used to change the lexer state befor the parser continues.
 */
interface ILexerState
{
    /**
     * @property int $CurrentState Current parser state (terminal/non-terminal).
     * @property \Devsense\PHP\Syntax\CompleteToken $CurrentToken Current token that caused the error.
     * @property \Devsense\PHP\Syntax\CompleteToken $PreviousToken Last token before the current one.
     */
    /**
     * Checks if the token is expected.
     * @param int $token Terget token.
     * @return bool True if token is expected, False otherwise.
     */
    public function IsExpectedToken($token);

    /**
     * Get a future token, indexed from the current one (0) to the end. Method is able to return tokens beyond the end of the code (returns  in that case).
     * @param int $index Index of the future token (0 for current token).
     * @return \Devsense\PHP\Syntax\CompleteToken The future token.
     */
    public function Lookahead($index);

    /**
     * Set a new future token. The tokens with the index equal or greater than the new one are moved by one space.
     * @param int $index Index of the new token (0 for current token).
     * @param \Devsense\PHP\Syntax\CompleteToken $token The new token.
     * @return void
     */
    public function SetToken($index, $token);

    /**
     * Remove a future token.
     * @param int $index Index of the removed token (0 for current token).
     * @return void
     */
    public function RemoveToken($index);

}
