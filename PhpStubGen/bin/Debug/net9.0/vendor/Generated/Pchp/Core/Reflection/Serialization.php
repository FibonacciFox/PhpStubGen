<?php
declare(strict_types=1);

namespace Pchp\Core\Reflection;

/**
 * Stub generated from .NET type Pchp.Core.Reflection.Serialization
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Serialization
{
    /**
     * Copies fields from  object to  object. Types of both objects must be the same.
     * @param \Pchp\Core\Reflection\PhpTypeInfo $tinfo Type of both objects.
     * @param \System\Object $source Source instance.
     * @param \System\Object $target Target instance.
     * @return void
     */
    public static function MemberwiseClone($tinfo, $source, $target) {}

    /**
     * Formats a property name for serialization according to its visibility and declaing type.
     * @param \Pchp\Core\Reflection\PhpPropertyInfo $property The property info.
     * @return string The property name formatted according to the  as used by PHP serialization.
     */
    public static function FormatSerializedPropertyName($property) {}

}
