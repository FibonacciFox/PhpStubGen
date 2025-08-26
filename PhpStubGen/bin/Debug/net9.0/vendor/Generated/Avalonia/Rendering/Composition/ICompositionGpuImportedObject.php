<?php
declare(strict_types=1);

namespace Avalonia\Rendering\Composition;

/**
 * Stub generated from .NET type Avalonia.Rendering.Composition.ICompositionGpuImportedObject
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An imported GPU object that's usable by composition APIs
 */
interface ICompositionGpuImportedObject extends \System\IAsyncDisposable
{
    /**
     * @property \System\Threading\Tasks\Task $ImportCompleted Tracks the import status of the object. Once the task is completed, the user code is allowed to free the resource owner in case when a non-owning sharing handle was used.
     * @property \System\Threading\Tasks\Task $ImportCompeted
     * @property bool $IsLost Indicates if the device context this instance is associated with is no longer available
     */
}
