<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Linq;

/**
 * Stub generated from .NET type Newtonsoft.Json.Linq.JsonLoadSettings
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the settings used when loading JSON.
 */
class JsonLoadSettings
{
    /**
     * @var \Newtonsoft\Json\Linq\CommentHandling
     * Gets or sets how JSON comments are handled when loading JSON. The default value is .
     */
    public $CommentHandling;

    /**
     * @var \Newtonsoft\Json\Linq\LineInfoHandling
     * Gets or sets how JSON line info is handled when loading JSON. The default value is .
     */
    public $LineInfoHandling;

    /**
     * @var \Newtonsoft\Json\Linq\DuplicatePropertyNameHandling
     * Gets or sets how duplicate property names in JSON objects are handled when loading JSON. The default value is .
     */
    public $DuplicatePropertyNameHandling;

}
