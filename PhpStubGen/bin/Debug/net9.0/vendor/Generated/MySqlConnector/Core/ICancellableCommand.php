<?php
declare(strict_types=1);

namespace MySqlConnector\Core;

/**
 * Stub generated from .NET type MySqlConnector.Core.ICancellableCommand
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * provides an internal abstraction over operations that can be cancelled:  and .
 */
interface ICancellableCommand
{
    /**
     * @property int $CommandId
     * @property int $CommandTimeout
     * @property int $CancelAttemptCount
     * @property \MySqlConnector\MySqlConnection $Connection
     * @property bool $IsTimedOut
     */
    /**
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \System\IDisposable
     */
    public function RegisterCancel($cancellationToken);

    /**
     * @param int $milliseconds
     * @return void
     */
    public function SetTimeout($milliseconds);

}
