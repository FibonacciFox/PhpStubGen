<?php
declare(strict_types=1);

namespace Peachpie\Library\RegularExpressions;

/**
 * Stub generated from .NET type Peachpie.Library.RegularExpressions.Capture
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the results from a single subexpression capture. The object represents one substring for a single successful capture.
 */
class Capture
{
    /**
     * @var int
     * Returns the position in the original string where the first character of captured substring was found.
     */
    public $Index;

    /**
     * @var int
     * Returns the length of the captured substring.
     */
    public $Length;

    /**
     * @var string
     * Returns the value of this Regex Capture.
     */
    public $Value;

    /**
     * Returns the substring that was matched.
     * @return string
     */
    public function ToString() {}

}
