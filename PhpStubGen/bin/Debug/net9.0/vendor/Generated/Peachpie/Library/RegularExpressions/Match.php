<?php
declare(strict_types=1);

namespace Peachpie\Library\RegularExpressions;

/**
 * Stub generated from .NET type Peachpie.Library.RegularExpressions.Match
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the results from a single regular expression match.
 */
class Match extends \Peachpie\Library\RegularExpressions\Group
{
    /**
     * @var \Peachpie\Library\RegularExpressions\Match
     * Returns an empty Match object.
     */
    public static $Empty;

    /**
     * @var \Peachpie\Library\RegularExpressions\GroupCollection
     */
    public $Groups;

    /**
     * @var \Peachpie\Library\RegularExpressions\PcreGroupCollection
     */
    public $PcreGroups;

    /**
     * Returns a new Match with the results for the next match, starting at the position at which the last match ended (at the character beyond the last matched character).
     * @return \Peachpie\Library\RegularExpressions\Match
     */
    public function NextMatch() {}

    /**
     * Returns the expansion of the passed replacement pattern. For example, if the replacement pattern is ?$1$2?, Result returns the concatenation of Group(1).ToString() and Group(2).ToString().
     * @param string $replacement
     * @return string
     */
    public function Result($replacement) {}

    /**
     * Returns a Match instance equivalent to the one supplied that is safe to share between multiple threads.
     * @param \Peachpie\Library\RegularExpressions\Match $inner
     * @return \Peachpie\Library\RegularExpressions\Match
     */
    public static function Synchronized($inner) {}

}
