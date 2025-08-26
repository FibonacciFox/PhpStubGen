<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.IPhpAutoloadService
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An interface providing methods for the autoload mechanism in PHP.
 */
interface IPhpAutoloadService
{
    /**
     * Performs autoload of given type name and gets its  (type descriptor).
     * @param string $fullName Full class, interface or trait name.
     * @return \Pchp\Core\Reflection\PhpTypeInfo Type descriptor or a null reference if the process couldn't resolve the type.
     */
    public function AutoloadTypeByName($fullName);

}
