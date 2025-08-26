<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.SdkLogger
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An abstract interface class to providing real-time logging and status while resolving an SDK.
 */
abstract class SdkLogger
{
    /**
     * Log a build message to MSBuild.
     * @param string $message Message string.
     * @param \Microsoft\Build\Framework\MessageImportance $messageImportance Optional message importances. Default to low.
     * @return void
     */
    public function LogMessage($message, $messageImportance = null) {}

}
