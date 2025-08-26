<?php
declare(strict_types=1);

namespace HtmlAgilityPack;

/**
 * Stub generated from .NET type HtmlAgilityPack.MixedCodeDocumentFragment
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a base class for fragments in a mixed code document.
 */
abstract class MixedCodeDocumentFragment
{
    /**
     * @var string
     * Gets the fragement text.
     */
    public $FragmentText;

    /**
     * @var \HtmlAgilityPack\MixedCodeDocumentFragmentType
     * Gets the type of fragment.
     */
    public $FragmentType;

    /**
     * @var int
     * Gets the line number of the fragment.
     */
    public $Line;

    /**
     * @var int
     * Gets the line position (column) of the fragment.
     */
    public $LinePosition;

    /**
     * @var int
     * Gets the fragment position in the document's stream.
     */
    public $StreamPosition;

}
