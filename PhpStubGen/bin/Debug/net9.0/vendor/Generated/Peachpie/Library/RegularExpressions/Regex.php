<?php
declare(strict_types=1);

namespace Peachpie\Library\RegularExpressions;

/**
 * Stub generated from .NET type Peachpie.Library.RegularExpressions.Regex
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an immutable, compiled regular expression. Also contains static methods that allow use of regular expressions without instantiating a Regex explicitly.
 */
class Regex
{
    /**
     * @var \Peachpie\Library\RegularExpressions\RegexOptions
     * Returns the options passed into the constructor
     */
    public $Options;

    /**
     * @var \System\TimeSpan
     * The match timeout used by this Regex instance.
     */
    public $MatchTimeout;

    /**
     * @var bool
     * Indicates whether the regular expression matches from right to left.
     */
    public $RightToLeft;

    /**
     * @method bool IsMatch(string $input, string $pattern)
     * @method bool IsMatch(string $input, string $pattern, \Peachpie\Library\RegularExpressions\RegexOptions $options)
     * @method bool IsMatch(string $input, string $pattern, \Peachpie\Library\RegularExpressions\RegexOptions $options, \System\TimeSpan $matchTimeout)
     * @method bool IsMatch(string $input, int $startat)
     * @method \Peachpie\Library\RegularExpressions\Match Match(string $input, string $pattern)
     * @method \Peachpie\Library\RegularExpressions\Match Match(string $input, string $pattern, \Peachpie\Library\RegularExpressions\RegexOptions $options)
     * @method \Peachpie\Library\RegularExpressions\Match Match(string $input, string $pattern, \Peachpie\Library\RegularExpressions\RegexOptions $options, \System\TimeSpan $matchTimeout)
     * @method \Peachpie\Library\RegularExpressions\Match Match(string $input, int $startat)
     * @method \Peachpie\Library\RegularExpressions\Match Match(string $input, int $beginning, int $length)
     * @method \Peachpie\Library\RegularExpressions\MatchCollection Matches(string $input, string $pattern)
     * @method \Peachpie\Library\RegularExpressions\MatchCollection Matches(string $input, string $pattern, \Peachpie\Library\RegularExpressions\RegexOptions $options)
     * @method \Peachpie\Library\RegularExpressions\MatchCollection Matches(string $input, string $pattern, \Peachpie\Library\RegularExpressions\RegexOptions $options, \System\TimeSpan $matchTimeout)
     * @method \Peachpie\Library\RegularExpressions\MatchCollection Matches(string $input, int $startat)
     * @method string Replace(string $input, string $pattern, string $replacement)
     * @method string Replace(string $input, string $pattern, string $replacement, \Peachpie\Library\RegularExpressions\RegexOptions $options)
     * @method string Replace(string $input, string $pattern, string $replacement, \Peachpie\Library\RegularExpressions\RegexOptions $options, \System\TimeSpan $matchTimeout)
     * @method string Replace(string $input, string $replacement, int $count)
     * @method string Replace(string $input, string $replacement, int $count, int $startat)
     * @method string Replace(string $input, string $pattern, \Peachpie\Library\RegularExpressions\MatchEvaluator $evaluator)
     * @method string Replace(string $input, string $pattern, \Peachpie\Library\RegularExpressions\MatchEvaluator $evaluator, \Peachpie\Library\RegularExpressions\RegexOptions $options)
     * @method string Replace(string $input, string $pattern, \Peachpie\Library\RegularExpressions\MatchEvaluator $evaluator, \Peachpie\Library\RegularExpressions\RegexOptions $options, \System\TimeSpan $matchTimeout)
     * @method string Replace(string $input, \Peachpie\Library\RegularExpressions\MatchEvaluator $evaluator)
     * @method string Replace(string $input, \Peachpie\Library\RegularExpressions\MatchEvaluator $evaluator, int $count)
     * @method string Replace(string $input, \Peachpie\Library\RegularExpressions\MatchEvaluator $evaluator, int $count, int $startat)
     * @method array Split(string $input, string $pattern)
     * @method array Split(string $input, string $pattern, \Peachpie\Library\RegularExpressions\RegexOptions $options)
     * @method array Split(string $input, string $pattern, \Peachpie\Library\RegularExpressions\RegexOptions $options, \System\TimeSpan $matchTimeout)
     * @method array Split(string $input, int $count)
     * @method array Split(string $input, int $count, int $startat)
     */
    /**
     * Escapes a minimal set of metacharacters (\, *, +, ?, |, {, [, (, ), ^, $, ., #, and whitespace) by replacing them with their \ codes. This converts a string so that it can be used as a constant within a regular expression safely. (Note that the reason # and whitespace must be escaped is so the string can be used safely within an expression parsed with x mode. If future Regex features add additional metacharacters, developers should depend on Escape to escape those characters as well.)
     * @param string $str
     * @return string
     */
    public static function Escape($str) {}

    /**
     * Unescapes any escaped characters in the input string.
     * @param string $str
     * @return string
     */
    public static function Unescape($str) {}

    /**
     * Returns the regular expression pattern passed into the constructor
     * @return string
     */
    public function ToString() {}

    /**
     * Returns the GroupNameCollection for the regular expression. This collection contains the set of strings used to name capturing groups in the expression.
     * @return array
     */
    public function GetGroupNames() {}

    /**
     * Returns the integer group number corresponding to a group name.
     * @return array
     */
    public function GetGroupNumbers() {}

    /**
     * Retrieves a group name that corresponds to a group number.
     * @param int $i
     * @return string
     */
    public function GroupNameFromNumber($i) {}

    /**
     * Returns a group number that corresponds to a group name.
     * @param string $name
     * @return int
     */
    public function GroupNumberFromName($name) {}

    /**
     * Searches the input string for one or more matches using the previous pattern, options, and starting position.
     * @param string $input
     * @return bool
     */
    public function IsMatch($input) {}

    /**
     * Matches a regular expression with a string and returns the precise result as a RegexMatch object.
     * @param string $input
     * @return \Peachpie\Library\RegularExpressions\Match
     */
    public function Match($input) {}

    /**
     * Returns all the successful matches as if Match was called iteratively numerous times.
     * @param string $input
     * @return \Peachpie\Library\RegularExpressions\MatchCollection
     */
    public function Matches($input) {}

    /**
     * Replaces all occurrences of the previously defined pattern with the pattern, starting at the first character in the input string.
     * @param string $input
     * @param string $replacement
     * @return string
     */
    public function Replace($input, $replacement) {}

    /**
     * Splits the  string at the position defined by a previous pattern.
     * @param string $input
     * @return array
     */
    public function Split($input) {}

}
