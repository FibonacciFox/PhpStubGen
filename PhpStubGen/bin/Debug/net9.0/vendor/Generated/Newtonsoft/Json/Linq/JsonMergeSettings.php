<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Linq;

/**
 * Stub generated from .NET type Newtonsoft.Json.Linq.JsonMergeSettings
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the settings used when merging JSON.
 */
class JsonMergeSettings
{
    /**
     * @var \Newtonsoft\Json\Linq\MergeArrayHandling
     * Gets or sets the method used when merging JSON arrays.
     */
    public $MergeArrayHandling;

    /**
     * @var \Newtonsoft\Json\Linq\MergeNullValueHandling
     * Gets or sets how null value properties are merged.
     */
    public $MergeNullValueHandling;

    /**
     * @var \System\StringComparison
     * Gets or sets the comparison used to match property names while merging. The exact property name will be searched for first and if no matching property is found then the  will be used to match a property.
     */
    public $PropertyNameComparison;

}
