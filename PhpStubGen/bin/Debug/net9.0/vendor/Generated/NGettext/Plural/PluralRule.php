<?php
declare(strict_types=1);

namespace NGettext\Plural;

/**
 * Stub generated from .NET type NGettext.Plural.PluralRule
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Default plural rule implementation which uses a evaluation delegate instance to evaluate a plural form.
 */
class PluralRule implements \NGettext\Plural\IPluralRule
{
    /**
     * @var int
     * Maximum number of plural forms supported.
     */
    public $NumPlurals;

    /**
     * Evaluates a number and returns a plural form index.
     * @param int $number Number which needs to be evaluated.
     * @return int Plural form index.
     */
    public function Evaluate($number) {}

    /**
     * @return int
     */
    public function get_NumPlurals() {}

}
