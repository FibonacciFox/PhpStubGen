<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.PhpMemberAttributesExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * extension methods.
 */
abstract class PhpMemberAttributesExtensions
{
    /**
     * Gets value indicating a trait declaration.
     * @param \Devsense\PHP\Syntax\PhpMemberAttributes $attrs
     * @return bool
     */
    public static function IsTrait($attrs) {}

    /**
     * Gets value indicating an interface declaration.
     * @param \Devsense\PHP\Syntax\PhpMemberAttributes $attrs
     * @return bool
     */
    public static function IsInterface($attrs) {}

    /**
     * Gets value indicating an interface declaration.
     * @param \Devsense\PHP\Syntax\PhpMemberAttributes $attrs
     * @return bool
     */
    public static function IsEnum($attrs) {}

    /**
     * Gets value indicating the member is read-only.
     * @param \Devsense\PHP\Syntax\PhpMemberAttributes $attrs
     * @return bool
     */
    public static function IsReadOnly($attrs) {}

}
