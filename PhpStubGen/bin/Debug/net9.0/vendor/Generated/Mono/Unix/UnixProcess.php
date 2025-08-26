<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.UnixProcess
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class UnixProcess
{
    /**
     * @var int
     */
    public $Id;

    /**
     * @var bool
     */
    public $HasExited;

    /**
     * @var int
     */
    public $ExitCode;

    /**
     * @var bool
     */
    public $HasSignaled;

    /**
     * @var \Mono\Unix\Native\Signum
     */
    public $TerminationSignal;

    /**
     * @var bool
     */
    public $HasStopped;

    /**
     * @var \Mono\Unix\Native\Signum
     */
    public $StopSignal;

    /**
     * @var int
     */
    public $ProcessGroupId;

    /**
     * @var int
     */
    public $SessionId;

    /**
     * @return \Mono\Unix\UnixProcess
     */
    public static function GetCurrentProcess() {}

    /**
     * @return int
     */
    public static function GetCurrentProcessId() {}

    /**
     * @return void
     */
    public function Kill() {}

    /**
     * @param \Mono\Unix\Native\Signum $signal
     * @return void
     */
    public function Signal($signal) {}

    /**
     * @return void
     */
    public function WaitForExit() {}

}
