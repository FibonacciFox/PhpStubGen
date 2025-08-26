<?php
declare(strict_types=1);

namespace HtmlAgilityPack;

/**
 * Stub generated from .NET type HtmlAgilityPack.HtmlEntity
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A utility class to replace special characters by entities and vice-versa. Follows HTML 4.0 specification found at http://www.w3.org/TR/html4/sgml/entities.html Follows Additional specification found at https://en.wikipedia.org/wiki/List_of_XML_and_HTML_character_entity_references See also: https://html.spec.whatwg.org/multipage/named-characters.html#named-character-references
 */
class HtmlEntity
{
    /**
     * @var bool
     */
    public static $UseWebUtility;

    /**
     * @method string Entitize(string $text)
     * @method string Entitize(string $text, bool $useNames)
     * @method string Entitize(string $text, bool $useNames, bool $entitizeQuotAmpAndLtGt)
     */
    /**
     * Replace known entities by characters.
     * @param string $text The source text.
     * @return string The result text.
     */
    public static function DeEntitize($text) {}

    /**
     * Clone and entitize an HtmlNode. This will affect attribute values and nodes' text. It will also entitize all child nodes.
     * @param \HtmlAgilityPack\HtmlNode $node The node to entitize.
     * @return \HtmlAgilityPack\HtmlNode An entitized cloned node.
     */
    public static function Entitize($node) {}

}
