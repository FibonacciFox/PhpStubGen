<?php
declare(strict_types=1);

namespace Tmds\DBus\Protocol;

/**
 * Stub generated from .NET type Tmds.DBus.Protocol.ClientSetupResult
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ClientSetupResult
{
    /**
     * @var string
     */
    public $ConnectionAddress;

    /**
     * @var \System\Object
     */
    public $TeardownToken;

    /**
     * @var string
     */
    public $UserId;

    /**
     * @var string
     */
    public $MachineId;

    /**
     * @var bool
     */
    public $SupportsFdPassing;

    /**
     * @var \System\IO\Stream
     */
    public $ConnectionStream;

}
