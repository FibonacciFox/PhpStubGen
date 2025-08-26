<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpExtensionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Assembly attribute indicating the assembly represents an extension. When this attribute is used on an assembly, declared types and methods are not visible to compiler as they are, instead, only public static members are visible as global declarations.  When used on the class, the attribute also annotates extension name and its set of functions.
 */
class PhpExtensionAttribute extends \System\Attribute
{
    /**
     * @var array
     * Extensions name list. Cannot be null.
     */
    public $Extensions;

    /**
     * @var string
     * Gets the first specified extension name or null.
     */
    public $FirstExtensionOrDefault;

    /**
     * @var \System\Type
     * Optional. Type of class that will be instantiated in order to subscribe to  events and/or perform one-time initialization.
     */
    public $Registrator;

    /**
     * @return string
     */
    public function ToString() {}

}
