<?php
declare(strict_types=1);

namespace System\Text\Json;

/**
 * Stub generated from .NET type System.Text.Json.JsonWriterOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows the user to define custom behavior when writing JSON using the .
 */
class JsonWriterOptions extends \System\ValueType
{
    /**
     * @var \System\Text\Encodings\Web\JavaScriptEncoder
     * Gets or sets the encoder to use when escaping strings, or  to use the default encoder.
     */
    public $Encoder;

    /**
     * @var bool
     * Gets or sets a value that indicates whether the  should format the JSON output, which includes indenting nested JSON tokens, adding new lines, and adding white space between property names and values.
     */
    public $Indented;

    /**
     * @var \System\Char
     */
    public $IndentCharacter;

    /**
     * @var int
     */
    public $IndentSize;

    /**
     * @var int
     */
    public $MaxDepth;

    /**
     * @var bool
     * Gets or sets a value that indicates whether the  should skip structural validation and allow the user to write invalid JSON.
     */
    public $SkipValidation;

    /**
     * @var string
     */
    public $NewLine;

}
