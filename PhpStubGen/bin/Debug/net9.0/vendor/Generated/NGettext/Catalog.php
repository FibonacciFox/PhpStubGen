<?php
declare(strict_types=1);

namespace NGettext;

/**
 * Stub generated from .NET type NGettext.Catalog
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a Gettext catalog instance.
 */
class Catalog implements \NGettext\ICatalog
{
    /**
     * @var \System\Globalization\CultureInfo
     * Current catalog locale.
     */
    public $CultureInfo;

    /**
     * @var \System\IFormatProvider
     * Current format provider. Current catalog culture format provider will be used by default.
     */
    public $FormatProvider;

    /**
     * @var \NGettext\Plural\IPluralRule
     * Gets or sets current plural form rule.
     */
    public $PluralRule;

    /**
     * @method string GetString(string $text, array $args)
     * @method string GetPluralString(string $text, string $pluralText, int $n, array $args)
     * @method string GetParticularString(string $context, string $text, array $args)
     * @method string GetParticularPluralString(string $context, string $text, string $pluralText, int $n, array $args)
     */
    /**
     * Loads data to the current catalog using specified loader instance.
     * @param \NGettext\Loaders\ILoader $loader Loader instance.
     * @return void
     */
    public function Load($loader) {}

    /**
     * Returns  translated into the selected language. Similar to gettext function.
     * @param string $text Text to translate.
     * @return string Translated text.
     */
    public function GetString($text) {}

    /**
     * Returns the plural form for  of the translation of . Similar to ngettext function.
     * @param string $text Singular form of message to translate.
     * @param string $pluralText Plural form of message to translate.
     * @param int $n Value that determines the plural form.
     * @return string Translated text.
     */
    public function GetPluralString($text, $pluralText, $n) {}

    /**
     * Returns  translated into the selected language using given . Similar to pgettext function.
     * @param string $context Context.
     * @param string $text Text to translate.
     * @return string Translated text.
     */
    public function GetParticularString($context, $text) {}

    /**
     * Returns the plural form for  of the translation of  using given . Similar to npgettext function.
     * @param string $context Context.
     * @param string $text Singular form of message to translate.
     * @param string $pluralText Plural form of message to translate.
     * @param int $n Value that determines the plural form.
     * @return string Translated text.
     */
    public function GetParticularPluralString($context, $text, $pluralText, $n) {}

    /**
     * Returns translated string for given  or  on fail.
     * @param string $messageId Message ID
     * @param string $defaultMessage Default message
     * @return string Translated string
     */
    public function GetStringDefault($messageId, $defaultMessage) {}

    /**
     * Returns translated plural string for given  or or  on fail.
     * @param string $messageId Message ID
     * @param string $defaultMessage Default message singular form
     * @param string $defaultPluralMessage Default message plural form
     * @param int $n Value that determines the plural form
     * @return string Translated string
     */
    public function GetPluralStringDefault($messageId, $defaultMessage, $defaultPluralMessage, $n) {}

    /**
     * Returns all translations for given .
     * @param string $messageId
     * @return array Returns all translations for given  or null if not found.
     */
    public function GetTranslations($messageId) {}

    /**
     * Checks whether given message ID is present in the loaded translation list.
     * @param string $messageId
     * @return bool
     */
    public function IsTranslationExist($messageId) {}

}
