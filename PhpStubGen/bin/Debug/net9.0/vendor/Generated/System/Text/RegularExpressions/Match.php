<?php
declare(strict_types=1);

namespace System\Text\RegularExpressions;

/**
 * Stub generated from .NET type System.Text.RegularExpressions.Match
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Match extends \System\Text\RegularExpressions\Group
{
    /**
     * @var \System\Text\RegularExpressions\Match
     */
    public static $Empty;

    /**
     * @var \System\Text\RegularExpressions\GroupCollection
     */
    public $Groups;

    /**
     * @return \System\Text\RegularExpressions\Match
     */
    public function NextMatch() {}

    /**
     * @param string $replacement
     * @return string
     */
    public function Result($replacement) {}

    /**
     * @param \System\Text\RegularExpressions\Match $inner
     * @return \System\Text\RegularExpressions\Match
     */
    public static function Synchronized($inner) {}

}
