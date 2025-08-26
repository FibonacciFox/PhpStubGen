<?php
declare(strict_types=1);

namespace Newtonsoft\Json;

/**
 * Stub generated from .NET type Newtonsoft.Json.JsonConverterAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Instructs the  to use the specified  when serializing the member or class.
 */
class JsonConverterAttribute extends \System\Attribute
{
    /**
     * @var \System\Type
     * Gets the  of the .
     */
    public $ConverterType;

    /**
     * @var array
     * The parameter list to use when constructing the  described by . If null, the default constructor is used.
     */
    public $ConverterParameters;

}
