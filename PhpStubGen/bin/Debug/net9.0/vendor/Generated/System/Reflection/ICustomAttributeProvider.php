<?php
declare(strict_types=1);

namespace System\Reflection;

/**
 * Stub generated from .NET type System.Reflection.ICustomAttributeProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ICustomAttributeProvider
{
    /**
     * @param bool $inherit
     * @return array
     */
    public function GetCustomAttributes($inherit);

    /**
     * @param \System\Type $attributeType
     * @param bool $inherit
     * @return bool
     */
    public function IsDefined($attributeType, $inherit);

    /**
     * @method array GetCustomAttributes(\System\Type $attributeType, bool $inherit)
     */
}
