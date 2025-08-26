<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.AnalyzerLoadFailureEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class AnalyzerLoadFailureEventArgs extends \System\EventArgs
{
    /**
     * @var string
     * If a specific analyzer failed to load the namespace-qualified name of its type, null otherwise.
     */
    public $TypeName;

    /**
     * @var string
     * Error message.
     */
    public $Message;

    /**
     * @var \Microsoft\CodeAnalysis\Diagnostics\AnalyzerLoadFailureEventArgs\FailureErrorCode
     * Error code.
     */
    public $ErrorCode;

    /**
     * @var \System\Exception
     * Exception that was thrown while loading the analyzer. May be null.
     */
    public $Exception;

}
