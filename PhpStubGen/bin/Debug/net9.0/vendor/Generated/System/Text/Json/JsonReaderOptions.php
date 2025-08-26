<?php
declare(strict_types=1);

namespace System\Text\Json;

/**
 * Stub generated from .NET type System.Text.Json.JsonReaderOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides the ability for the user to define custom behavior when reading JSON.
 */
class JsonReaderOptions extends \System\ValueType
{
    /**
     * @var \System\Text\Json\JsonCommentHandling
     * Gets or sets a value that determines how the  handles comments when reading through the JSON data.
     */
    public $CommentHandling;

    /**
     * @var int
     * Gets or sets the maximum depth allowed when reading JSON, with the default (that is, 0) indicating a maximum depth of 64.
     */
    public $MaxDepth;

    /**
     * @var bool
     * Gets or sets a value that defines whether an extra comma at the end of a list of JSON values in an object or array is allowed (and ignored) within the JSON payload being read.
     */
    public $AllowTrailingCommas;

    /**
     * @var bool
     */
    public $AllowMultipleValues;

}
