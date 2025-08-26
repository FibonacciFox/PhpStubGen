<?php
declare(strict_types=1);

namespace HtmlAgilityPack;

/**
 * Stub generated from .NET type HtmlAgilityPack.HtmlParseError
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a parsing error found during document parsing.
 */
class HtmlParseError
{
    /**
     * @var \HtmlAgilityPack\HtmlParseErrorCode
     * Gets the type of error.
     */
    public $Code;

    /**
     * @var int
     * Gets the line number of this error in the document.
     */
    public $Line;

    /**
     * @var int
     * Gets the column number of this error in the document.
     */
    public $LinePosition;

    /**
     * @var string
     * Gets a description for the error.
     */
    public $Reason;

    /**
     * @var string
     * Gets the the full text of the line containing the error.
     */
    public $SourceText;

    /**
     * @var int
     * Gets the absolute stream position of this error in the document, relative to the start of the document.
     */
    public $StreamPosition;

}
