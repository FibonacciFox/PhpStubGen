<?php
declare(strict_types=1);

namespace NGettext\Plural;

/**
 * Stub generated from .NET type NGettext.Plural.IPluralRuleTextParser
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a plural rule generator that can generate plural rules based on parsed text.
 */
interface IPluralRuleTextParser extends \NGettext\Plural\IPluralRuleGenerator
{
    /**
     * Sets a plural rule text representation that needs to be parsed.
     * @param string $pluralRuleText Plural rule text representation.
     * @return void
     */
    public function SetPluralRuleText($pluralRuleText);

}
