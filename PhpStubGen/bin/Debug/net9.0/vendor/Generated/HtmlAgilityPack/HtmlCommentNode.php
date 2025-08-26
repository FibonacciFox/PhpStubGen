<?php
declare(strict_types=1);

namespace HtmlAgilityPack;

/**
 * Stub generated from .NET type HtmlAgilityPack.HtmlCommentNode
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an HTML comment.
 */
class HtmlCommentNode extends \HtmlAgilityPack\HtmlNode
{
    /**
     * @var string
     * Gets or Sets the comment text of the node.
     */
    public $Comment;

    /**
     * @var string
     * Gets or Sets the HTML between the start and end tags of the object. In the case of a text node, it is equals to OuterHtml.
     */
    public $InnerHtml;

    /**
     * @var string
     * Gets or Sets the object and its content in HTML.
     */
    public $OuterHtml;

}
