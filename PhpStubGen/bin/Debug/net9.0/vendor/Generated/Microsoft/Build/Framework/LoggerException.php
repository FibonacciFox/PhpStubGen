<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.LoggerException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Exception that should be thrown by a logger when it cannot continue. Allows a logger to force the build to stop in an explicit way, when, for example, it receives invalid parameters, or cannot write to disk.
 */
class LoggerException extends \Microsoft\Build\Framework\BuildException\BuildExceptionBase
{
    /**
     * @var string
     * Gets the error code associated with this exception's message (not the inner exception).
     */
    public $ErrorCode;

    /**
     * @var string
     * Gets the F1-help keyword associated with this error, for the host IDE.
     */
    public $HelpKeyword;

    /**
     * ISerializable method which we must override since Exception implements this interface If we ever add new members to this class, we'll need to update this.
     * @param \System\Runtime\Serialization\SerializationInfo $info Serialization info
     * @param \System\Runtime\Serialization\StreamingContext $context Streaming context
     * @return void
     */
    public function GetObjectData($info, $context) {}

}
