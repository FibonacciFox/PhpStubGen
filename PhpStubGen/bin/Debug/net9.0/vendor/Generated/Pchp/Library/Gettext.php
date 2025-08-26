<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Gettext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Gettext
{
    /**
     * This function sets the domain to search within when calls are made to , usually named after an application.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $text_domain The new message domain, or nullto get the current setting without changing it.
     * @return string If successful, this function returns the current message domain, after possibly changing it.
     */
    public static function textdomain($ctx, $text_domain = null) {}

    /**
     * Sets the path for a domain.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $domain The domain.
     * @param string $directory The directory path.
     * @return string The full pathname for the  currently being set.
     */
    public static function bindtextdomain($ctx, $domain, $directory) {}

    /**
     * Currently not supported.
     * @param string $domain
     * @param string $codeset
     * @return bool
     */
    public static function bind_textdomain_codeset($domain, $codeset) {}

    /**
     * Currently not supported.
     * @param \Pchp\Core\Context $ctx
     * @param string $domain
     * @param string $message
     * @param int $category
     * @return string
     */
    public static function dcgettext($ctx, $domain, $message, $category) {}

    /**
     * Currently not supported.
     * @param \Pchp\Core\Context $ctx
     * @param string $domain
     * @param string $msgid1
     * @param string $msgid2
     * @param int $n
     * @param int $category
     * @return string
     */
    public static function dcngettext($ctx, $domain, $msgid1, $msgid2, $n, $category) {}

    /**
     * Overrides the domain for a single lookup.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $domain The domain.
     * @param string $message The message.
     * @return string Returns a translated string if one is found in the translation table, or the submitted message if not found.
     */
    public static function dgettext($ctx, $domain, $message) {}

    /**
     * Overrides the domain for a single plural message lookup.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $domain The domain.
     * @param string $msgid1 The singular message ID.
     * @param string $msgid2 The plural message ID.
     * @param int $n The number (e.g. item count) to determine the translation for the respective grammatical number.
     * @return string Returns correct plural form of message identified by  and for count .
     */
    public static function dngettext($ctx, $domain, $msgid1, $msgid2, $n) {}

    /**
     * Lookup a message in the current domain
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $message The message being translated.
     * @return string Returns a translated string if one is found in the translation table, or the submitted message if not found.
     */
    public static function gettext($ctx, $message) {}

    /**
     * Lookup a message in the current domain
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $message The message being translated.
     * @return string Returns a translated string if one is found in the translation table, or the submitted message if not found.
     */
    public static function _($ctx, $message) {}

    /**
     * The plural version of . Some languages have more than one form for plural messages dependent on the count.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $msgid1 The singular message ID.
     * @param string $msgid2 The plural message ID.
     * @param int $n The number (e.g. item count) to determine the translation for the respective grammatical number.
     * @return string Returns correct plural form of message identified by  and for count .
     */
    public static function ngettext($ctx, $msgid1, $msgid2, $n) {}

}
