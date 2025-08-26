<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.DependencyFilter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Dependency filter delegate. Used during TLog saves in order for tasks to selectively remove dependencies from the written graph.
 */
class DependencyFilter extends \System\MulticastDelegate
{
    /**
     * @param string $fullPath
     * @return bool
     */
    public function Invoke($fullPath) {}

    /**
     * @param string $fullPath
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($fullPath, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return bool
     */
    public function EndInvoke($result) {}

}
