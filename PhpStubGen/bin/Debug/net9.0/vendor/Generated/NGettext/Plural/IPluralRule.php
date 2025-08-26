<?php
declare(strict_types=1);

namespace NGettext\Plural;

/**
 * Stub generated from .NET type NGettext.Plural.IPluralRule
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a plural form rule which can generate a plural form index by given number.
 */
interface IPluralRule
{
    /**
     * @property int $NumPlurals Maximum number of plural forms supported.
     */
    /**
     * Evaluates a number and returns a plural form index.
     * @param int $number Number which needs to be evaluated.
     * @return int Plural form index.
     */
    public function Evaluate($number);

}
