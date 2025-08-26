<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.JsonContract
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contract details for a  used by the .
 */
abstract class JsonContract
{
    /**
     * @var \System\Type
     * Gets the underlying type for the contract.
     */
    public $UnderlyingType;

    /**
     * @var \System\Type
     * Gets or sets the type created during deserialization.
     */
    public $CreatedType;

    /**
     * @var \Newtonsoft\Json\JsonConverter
     * Gets or sets the default  for this contract.
     */
    public $Converter;

    /**
     * @var \Newtonsoft\Json\JsonConverter
     * Gets the internally resolved  for the contract's type. This converter is used as a fallback converter when no other converter is resolved. Setting  will always override this converter.
     */
    public $InternalConverter;

    /**
     * @var bool
     * Gets or sets a value indicating whether the default creator is non-public.
     */
    public $DefaultCreatorNonPublic;

}
