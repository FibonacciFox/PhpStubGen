<?php
declare(strict_types=1);

namespace Avalonia\Controls\Platform;

/**
 * Stub generated from .NET type Avalonia.Controls.Platform.IStorageProviderFactory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Factory allows to register custom storage provider instead of native implementation.
 */
interface IStorageProviderFactory
{
    /**
     * @param \Avalonia\Controls\TopLevel $topLevel
     * @return \Avalonia\Platform\Storage\IStorageProvider
     */
    public function CreateProvider($topLevel);

}
