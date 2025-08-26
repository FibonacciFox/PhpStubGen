<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Locale
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class manages locale information for PHP and interacts .NET Framework.
 */
abstract class Locale
{
    /**
     * Gets information about the current thread culture.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray The associative array of number and currency information.
     */
    public static function localeconv($ctx) {}

    /**
     * Sets or gets the current thread culture settings.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Library\Locale\Category $category A category to be modified. The only supported value in this version is .
     * @param \Pchp\Core\PhpValue $locale Either an instance of  containing locales or a locale.
     * @param array $moreLocales If  is not of type  contains locales, ignored otherwise.
     * @return string The culture string (e.g. "en-US").
     */
    public static function setlocale($ctx, $category, $locale, $moreLocales) {}

    /**
     * Compares two specified strings, honoring their case, using culture specific comparison.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $str1 A string.
     * @param string $str2 A string.
     * @return int Returns -1 if  is less than ; +1 if  is greater than , and 0 if they are equal.
     */
    public static function strcoll($ctx, $str1, $str2) {}

    /**
     * Not supported.
     * @param int $item
     * @return string
     */
    public static function nl_langinfo($item) {}

}
