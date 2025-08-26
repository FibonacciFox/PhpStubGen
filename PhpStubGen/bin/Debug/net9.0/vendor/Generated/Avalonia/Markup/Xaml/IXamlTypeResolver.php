<?php
declare(strict_types=1);

namespace Avalonia\Markup\Xaml;

/**
 * Stub generated from .NET type Avalonia.Markup.Xaml.IXamlTypeResolver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IXamlTypeResolver
{
    /**
     * @param string $qualifiedTypeName
     * @return \System\Type
     */
    public function Resolve($qualifiedTypeName);

}
