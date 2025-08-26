<?php
declare(strict_types=1);

namespace Peachpie\Library\Scripting;

/**
 * Stub generated from .NET type Peachpie.Library.Scripting.PhpToken
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a token returned by .
 */
class PhpToken implements \Stringable
{
    /**
     * @var int
     * One of the T_* constants, or an ASCII codepoint representing a single-char token.
     */
    public $id;

    /**
     * @var string
     * The textual content of the token.
     */
    public $text;

    /**
     * @var int
     * The line number (1-based) of the token.
     */
    public $line;

    /**
     * @var int
     * The position (0-based) in the tokenized string.
     */
    public $pos;

    /**
     * Initializes the object.
     * @param int $id
     * @param string $text
     * @param int $line
     * @param int $pos
     * @return void
     */
    public function __construct($id, $text, $line = null, $pos = null) {}

    /**
     * Returns the name of the token or NULL.
     * @return string
     */
    public function getTokenName() {}

    /**
     * Tells whether the token is of given kind.
     * @param \Pchp\Core\PhpValue $kind
     * @return bool
     */
    public function is($kind) {}

    /**
     * Tells whether the token would be ignored by the PHP parser.
     * @return bool
     */
    public function isIgnorable() {}

    /**
     * Gets the textual content of the token.
     * @return string
     */
    public function __toString() {}

    /**
     * Gets the textual content of the token.
     * @return string
     */
    public function ToString() {}

    /**
     * Returns an array of PhpToken objects.
     * @param string $code
     * @param int $flags
     * @return \Pchp\Core\PhpArray
     */
    public static function tokenize($code, $flags = null) {}

}
