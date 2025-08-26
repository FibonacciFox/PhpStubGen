<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpResource
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for PHP Resources - both built-in and extension-resources. Resources rely on GC Finalization - override FreeManaged for cleanup. When printing a resource variable in PHP, "Resource id #x" prints out.
 */
class PhpResource implements \System\IDisposable, \Pchp\Core\IPhpConvertible, \Pchp\Core\IPhpPrintable
{
    /**
     * @var \Pchp\Core\PhpResource
     * An invalid resource instance.
     */
    public static $Invalid;

    /**
     * @var int
     * Identifier of a PhpResource instance. Unique index starting at 1
     */
    public $Id;

    /**
     * @var string
     * Type resource name - string to be reported to user when dumping a resource.
     */
    public $TypeName;

    /**
     * @var bool
     * false if the resource has been already disposed
     */
    public $IsValid;

    /**
     * Returns a string that represents the current PhpResource.
     * @return string 'Resource id #{ID}'
     */
    public function ToString() {}

    /**
     * Disposes the resource.
     * @return void
     */
    public function Dispose() {}

    /**
     * Converts the object to .
     * @return float
     */
    public function ToDouble() {}

    /**
     * Converts the object to .
     * @return int
     */
    public function ToLong() {}

    /**
     * Converts the object to .
     * @return bool
     */
    public function ToBoolean() {}

    /**
     * In case of a non class object, boxes value to an object.
     * @return \System\Object
     */
    public function ToClass() {}

    /**
     * Converts the object to array.
     * @return \Pchp\Core\PhpArray
     */
    public function ToArray() {}

}
