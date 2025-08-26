<?php
declare(strict_types=1);

namespace System\Text\RegularExpressions;

/**
 * Stub generated from .NET type System.Text.RegularExpressions.Regex
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Regex implements \System\Runtime\Serialization\ISerializable
{
    /**
     * @var \System\Text\RegularExpressions\RegexOptions
     */
    public $Options;

    /**
     * @var bool
     */
    public $RightToLeft;

    /**
     * @var int
     */
    public static $CacheSize;

    /**
     * @var \System\TimeSpan
     */
    public $MatchTimeout;

    /**
     * @method void CompileToAssembly(array $regexinfos, \System\Reflection\AssemblyName $assemblyname, array $attributes)
     * @method void CompileToAssembly(array $regexinfos, \System\Reflection\AssemblyName $assemblyname, array $attributes, string $resourceFile)
     * @method int Count(string $input, string $pattern)
     * @method int Count(string $input, string $pattern, \System\Text\RegularExpressions\RegexOptions $options)
     * @method int Count(string $input, string $pattern, \System\Text\RegularExpressions\RegexOptions $options, \System\TimeSpan $matchTimeout)
     * @method bool IsMatch(string $input, string $pattern)
     * @method bool IsMatch(string $input, string $pattern, \System\Text\RegularExpressions\RegexOptions $options)
     * @method bool IsMatch(string $input, string $pattern, \System\Text\RegularExpressions\RegexOptions $options, \System\TimeSpan $matchTimeout)
     * @method bool IsMatch(string $input, int $startat)
     * @method \System\Text\RegularExpressions\Match Match(string $input, string $pattern)
     * @method \System\Text\RegularExpressions\Match Match(string $input, string $pattern, \System\Text\RegularExpressions\RegexOptions $options)
     * @method \System\Text\RegularExpressions\Match Match(string $input, string $pattern, \System\Text\RegularExpressions\RegexOptions $options, \System\TimeSpan $matchTimeout)
     * @method \System\Text\RegularExpressions\Match Match(string $input, int $startat)
     * @method \System\Text\RegularExpressions\Match Match(string $input, int $beginning, int $length)
     * @method \System\Text\RegularExpressions\MatchCollection Matches(string $input, string $pattern)
     * @method \System\Text\RegularExpressions\MatchCollection Matches(string $input, string $pattern, \System\Text\RegularExpressions\RegexOptions $options)
     * @method \System\Text\RegularExpressions\MatchCollection Matches(string $input, string $pattern, \System\Text\RegularExpressions\RegexOptions $options, \System\TimeSpan $matchTimeout)
     * @method \System\Text\RegularExpressions\MatchCollection Matches(string $input, int $startat)
     * @method string Replace(string $input, string $pattern, string $replacement)
     * @method string Replace(string $input, string $pattern, string $replacement, \System\Text\RegularExpressions\RegexOptions $options)
     * @method string Replace(string $input, string $pattern, string $replacement, \System\Text\RegularExpressions\RegexOptions $options, \System\TimeSpan $matchTimeout)
     * @method string Replace(string $input, string $replacement, int $count)
     * @method string Replace(string $input, string $replacement, int $count, int $startat)
     * @method string Replace(string $input, string $pattern, \System\Text\RegularExpressions\MatchEvaluator $evaluator)
     * @method string Replace(string $input, string $pattern, \System\Text\RegularExpressions\MatchEvaluator $evaluator, \System\Text\RegularExpressions\RegexOptions $options)
     * @method string Replace(string $input, string $pattern, \System\Text\RegularExpressions\MatchEvaluator $evaluator, \System\Text\RegularExpressions\RegexOptions $options, \System\TimeSpan $matchTimeout)
     * @method string Replace(string $input, \System\Text\RegularExpressions\MatchEvaluator $evaluator)
     * @method string Replace(string $input, \System\Text\RegularExpressions\MatchEvaluator $evaluator, int $count)
     * @method string Replace(string $input, \System\Text\RegularExpressions\MatchEvaluator $evaluator, int $count, int $startat)
     * @method array Split(string $input, string $pattern)
     * @method array Split(string $input, string $pattern, \System\Text\RegularExpressions\RegexOptions $options)
     * @method array Split(string $input, string $pattern, \System\Text\RegularExpressions\RegexOptions $options, \System\TimeSpan $matchTimeout)
     * @method array Split(string $input, int $count)
     * @method array Split(string $input, int $count, int $startat)
     */
    /**
     * @param array $regexinfos
     * @param \System\Reflection\AssemblyName $assemblyname
     * @return void
     */
    public static function CompileToAssembly($regexinfos, $assemblyname) {}

    /**
     * @param string $str
     * @return string
     */
    public static function Escape($str) {}

    /**
     * @param string $str
     * @return string
     */
    public static function Unescape($str) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return array
     */
    public function GetGroupNames() {}

    /**
     * @return array
     */
    public function GetGroupNumbers() {}

    /**
     * @param int $i
     * @return string
     */
    public function GroupNameFromNumber($i) {}

    /**
     * @param string $name
     * @return int
     */
    public function GroupNumberFromName($name) {}

    /**
     * @param string $input
     * @return int
     */
    public function Count($input) {}

    /**
     * @param string $input
     * @return bool
     */
    public function IsMatch($input) {}

    /**
     * @param string $input
     * @return \System\Text\RegularExpressions\Match
     */
    public function Match($input) {}

    /**
     * @param string $input
     * @return \System\Text\RegularExpressions\MatchCollection
     */
    public function Matches($input) {}

    /**
     * @param string $input
     * @param string $replacement
     * @return string
     */
    public function Replace($input, $replacement) {}

    /**
     * @param string $input
     * @return array
     */
    public function Split($input) {}

    /**
     * @param \System\Runtime\Serialization\SerializationInfo $info
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @return void
     */
    public function GetObjectData($info, $context) {}

}
