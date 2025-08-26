<?php
declare(strict_types=1);

namespace Peachpie\Library\Scripting;

/**
 * Stub generated from .NET type Peachpie.Library.Scripting.Tokenizer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Tokenizer
{
    /**
     * Get the symbolic name of a given PHP token.
     * @param int $token
     * @return string
     */
    public static function token_name($token) {}

    /**
     * Split given source into PHP tokens.
     * @param string $source The PHP source to parse.
     * @param int $flags
     * @return \Pchp\Core\PhpArray An array of token identifiers. Each individual token identifier is either a single character (i.e.: ;, ., >, !, etc...), or a three element array containing the token index in element 0, the string content of the original token in element 1 and the line number in element 2.
     */
    public static function token_get_all($source, $flags = null) {}

}
