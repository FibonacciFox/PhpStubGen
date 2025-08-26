<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.LocalizableResourceString
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A localizable resource string that may possibly be formatted differently depending on culture.
 */
class LocalizableResourceString extends \Microsoft\CodeAnalysis\LocalizableString implements \Roslyn\Utilities\IObjectWritable
{
    /**
     * @param \Roslyn\Utilities\ObjectWriter $writer
     * @return void
     */
    public function WriteTo($writer) {}

    /**
     * @return bool
     */
    public function get_ShouldReuseInSerialization() {}

}
