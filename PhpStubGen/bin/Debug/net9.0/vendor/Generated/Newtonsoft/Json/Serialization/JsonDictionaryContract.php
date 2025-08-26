<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.JsonDictionaryContract
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contract details for a  used by the .
 */
class JsonDictionaryContract extends \Newtonsoft\Json\Serialization\JsonContainerContract
{
    /**
     * @var \System\Type
     * Gets the  of the dictionary keys.
     */
    public $DictionaryKeyType;

    /**
     * @var \System\Type
     * Gets the  of the dictionary values.
     */
    public $DictionaryValueType;

    /**
     * @var bool
     * Gets a value indicating whether the creator has a parameter with the dictionary values.
     */
    public $HasParameterizedCreator;

}
