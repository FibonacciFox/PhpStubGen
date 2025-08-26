<?php
declare(strict_types=1);

namespace NGettext\Plural;

/**
 * Stub generated from .NET type NGettext.Plural.AstPluralRuleGenerator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Plural rule generator that can parse a string that contains a plural rule and generate an AstPluralRule from it.
 */
class AstPluralRuleGenerator extends \NGettext\Plural\DefaultPluralRuleGenerator implements \NGettext\Plural\IPluralRuleTextParser
{
    /**
     * @var \NGettext\Plural\Ast\AstTokenParser
     * An instance of the  class that will be used to parse a plural rule string into an abstract syntax tree.
     */
    public $Parser;

    /**
     * Sets a plural rule text representation that needs to be parsed.
     * @param string $pluralRuleText Plural rule text representation.
     * @return void
     */
    public function SetPluralRuleText($pluralRuleText) {}

    /**
     * Creates a plural rule for given culture.
     * @param \System\Globalization\CultureInfo $cultureInfo
     * @return \NGettext\Plural\IPluralRule
     */
    public function CreateRule($cultureInfo) {}

    /**
     * Parses value of the 'nplurals' parameter from the plural rule text.
     * @param string $input
     * @return int
     */
    public function ParseNumPlurals($input) {}

    /**
     * Parses value of the 'plural' parameter from the plural rule text.
     * @param string $input
     * @return string
     */
    public function ParsePluralFormulaText($input) {}

}
