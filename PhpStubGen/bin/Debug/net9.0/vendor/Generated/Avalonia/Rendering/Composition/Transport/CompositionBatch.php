<?php
declare(strict_types=1);

namespace Avalonia\Rendering\Composition\Transport;

/**
 * Stub generated from .NET type Avalonia.Rendering.Composition.Transport.CompositionBatch
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a group of serialized changes from the UI thread to be atomically applied at the render thread
 */
class CompositionBatch
{
    /**
     * @var \System\Threading\Tasks\Task
     * Indicates that batch got deserialized on the render thread and will soon be rendered. It's generally a good time to start producing the next one
     */
    public $Processed;

    /**
     * @var \System\Threading\Tasks\Task
     * Indicates that batch got rendered on the render thread. It's generally a good time to start producing the next one
     */
    public $Rendered;

}
