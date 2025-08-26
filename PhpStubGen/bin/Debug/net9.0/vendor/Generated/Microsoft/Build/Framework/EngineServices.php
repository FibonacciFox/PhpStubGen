<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.EngineServices
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Exposes build engine functionality that was made available in newer versions of MSBuild.
 */
abstract class EngineServices
{
    /**
     * @var int
     * Gets an explicit version of this class.
     */
    public $Version;

    /**
     * @var bool
     * Returns  if the build is configured to log all task inputs.
     */
    public $IsTaskInputLoggingEnabled;

    /**
     * Returns  if the given message importance is not guaranteed to be ignored by registered loggers.
     * @param \Microsoft\Build\Framework\MessageImportance $importance The importance to check.
     * @return bool True if messages of the given importance should be logged, false if it's guaranteed that such messages would be ignored.
     */
    public function LogsMessagesOfImportance($importance) {}

}
