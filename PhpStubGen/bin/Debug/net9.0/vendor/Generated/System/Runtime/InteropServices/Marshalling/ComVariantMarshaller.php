<?php
declare(strict_types=1);

namespace System\Runtime\InteropServices\Marshalling;

/**
 * Stub generated from .NET type System.Runtime.InteropServices.Marshalling.ComVariantMarshaller
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ComVariantMarshaller
{
    /**
     * @param \System\Object $managed
     * @return \System\Runtime\InteropServices\Marshalling\ComVariant
     */
    public static function ConvertToUnmanaged($managed) {}

    /**
     * @param \System\Runtime\InteropServices\Marshalling\ComVariant $unmanaged
     * @return \System\Object
     */
    public static function ConvertToManaged($unmanaged) {}

    /**
     * @param \System\Runtime\InteropServices\Marshalling\ComVariant $unmanaged
     * @return void
     */
    public static function Free($unmanaged) {}

}
