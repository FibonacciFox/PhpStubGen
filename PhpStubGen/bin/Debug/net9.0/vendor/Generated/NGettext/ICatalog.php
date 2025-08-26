<?php
declare(strict_types=1);

namespace NGettext;

/**
 * Stub generated from .NET type NGettext.ICatalog
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a Gettext catalog instance.
 */
interface ICatalog
{
    /**
     * Returns  translated into the selected language. Similar to gettext function.
     * @param string $text Text to translate.
     * @return string Translated text.
     */
    public function GetString($text);

    /**
     * Returns the plural form for  of the translation of . Similar to ngettext function.
     * @param string $text Singular form of message to translate.
     * @param string $pluralText Plural form of message to translate.
     * @param int $n Value that determines the plural form.
     * @return string Translated text.
     */
    public function GetPluralString($text, $pluralText, $n);

    /**
     * Returns  translated into the selected language using given . Similar to pgettext function.
     * @param string $context Context.
     * @param string $text Text to translate.
     * @return string Translated text.
     */
    public function GetParticularString($context, $text);

    /**
     * Returns the plural form for  of the translation of  using given . Similar to npgettext function.
     * @param string $context Context.
     * @param string $text Singular form of message to translate.
     * @param string $pluralText Plural form of message to translate.
     * @param int $n Value that determines the plural form.
     * @return string Translated text.
     */
    public function GetParticularPluralString($context, $text, $pluralText, $n);

    /**
     * @method string GetString(string $text, array $args)
     * @method string GetPluralString(string $text, string $pluralText, int $n, array $args)
     * @method string GetParticularString(string $context, string $text, array $args)
     * @method string GetParticularPluralString(string $context, string $text, string $pluralText, int $n, array $args)
     */
}
