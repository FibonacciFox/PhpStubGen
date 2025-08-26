<?php
declare(strict_types=1);

namespace System\Text\Json;

/**
 * Stub generated from .NET type System.Text.Json.JsonDocumentOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides the ability for the user to define custom behavior when parsing JSON to create a .
 */
class JsonDocumentOptions extends \System\ValueType
{
    /**
     * @var \System\Text\Json\JsonCommentHandling
     * Gets or sets a value that determines how the  handles comments when reading through the JSON data.
     */
    public $CommentHandling;

    /**
     * @var int
     * Gets or sets the maximum depth allowed when parsing JSON data, with the default (that is, 0) indicating a maximum depth of 64.
     */
    public $MaxDepth;

    /**
     * @var bool
     * Gets or sets a value that indicates whether an extra comma at the end of a list of JSON values in an object or array is allowed (and ignored) within the JSON payload being read.
     */
    public $AllowTrailingCommas;

}
