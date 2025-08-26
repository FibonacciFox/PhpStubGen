<?php
declare(strict_types=1);

namespace Peachpie\Library\RegularExpressions;

/**
 * Stub generated from .NET type Peachpie.Library.RegularExpressions.Group
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the results from a single capturing group. A capturing group can capture zero, one, or more strings in a single match because of quantifiers, so Group supplies a collection of Capture objects.
 */
class Group extends \Peachpie\Library\RegularExpressions\Capture
{
    /**
     * @var int
     * Index within containing .
     */
    public $Id;

    /**
     * @var bool
     */
    public $IsNamedGroup;

    /**
     * @var bool
     * Indicates whether the match is successful.
     */
    public $Success;

    /**
     * @var string
     */
    public $Name;

    /**
     * @var \Peachpie\Library\RegularExpressions\CaptureCollection
     * Returns a collection of all the captures matched by the capturing group, in innermost-leftmost-first order (or innermost-rightmost-first order if compiled with the "r" option). The collection may have zero or more items.
     */
    public $Captures;

    /**
     * Returns a Group object equivalent to the one supplied that is safe to share between multiple threads.
     * @param \Peachpie\Library\RegularExpressions\Group $inner
     * @return \Peachpie\Library\RegularExpressions\Group
     */
    public static function Synchronized($inner) {}

}
