<?php
declare(strict_types=1);

namespace System\Runtime\InteropServices\Marshalling;

/**
 * Stub generated from .NET type System.Runtime.InteropServices.Marshalling.ComVariantMarshaller.RefPropagate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RefPropagate extends \System\ValueType
{
    /**
     * @param \System\Runtime\InteropServices\Marshalling\ComVariant $unmanaged
     * @return void
     */
    public function FromUnmanaged($unmanaged) {}

    /**
     * @param \System\Object $managed
     * @return void
     */
    public function FromManaged($managed) {}

    /**
     * @return \System\Runtime\InteropServices\Marshalling\ComVariant
     */
    public function ToUnmanaged() {}

    /**
     * @return \System\Object
     */
    public function ToManaged() {}

    /**
     * @return void
     */
    public function Free() {}

}
