<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.ScriptDiedException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Thrown by exit/die language constructs to cause immediate termination of a script being executed.
 */
class ScriptDiedException extends \Pchp\Core\PhpErrorException
{
    /**
     * @var \Pchp\Core\PhpValue
     * The exist status.
     */
    public $Status;

    /**
     * @var int
     * Gets exit code from the status code.
     */
    public $ExitCode;

    /**
     * @var string
     */
    public $Message;

    /**
     * Status of a different type than integer is printed, exit code according to PHP semantic is returned.
     * @param \Pchp\Core\Context $ctx
     * @return int
     */
    public function ProcessStatus($ctx) {}

}
