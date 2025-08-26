<?php
declare(strict_types=1);

namespace System\Text\Json;

/**
 * Stub generated from .NET type System.Text.Json.JsonReaderState
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines an opaque type that holds and saves all the relevant state information, which must be provided to the  to continue reading after processing incomplete data.
 */
class JsonReaderState extends \System\ValueType
{
    /**
     * @var \System\Text\Json\JsonReaderOptions
     * Gets the custom behavior to use when reading JSON data using the  struct that may deviate from strict adherence to the JSON specification, which is the default behavior.
     */
    public $Options;

}
