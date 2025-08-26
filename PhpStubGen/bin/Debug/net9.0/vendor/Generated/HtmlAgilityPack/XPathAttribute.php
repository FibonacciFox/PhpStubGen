<?php
declare(strict_types=1);

namespace HtmlAgilityPack;

/**
 * Stub generated from .NET type HtmlAgilityPack.XPathAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Includes XPath and . XPath for finding html tags and  for specify which part of  you want to return.
 */
class XPathAttribute extends \System\Attribute
{
    /**
     * @var string
     * XPath Expression that is used to find related html node.
     */
    public $XPath;

    /**
     * @var string
     * Html Attribute name
     */
    public $AttributeName;

    /**
     * @var \HtmlAgilityPack\ReturnType
     * The methode of output
     */
    public $NodeReturnType;

}
