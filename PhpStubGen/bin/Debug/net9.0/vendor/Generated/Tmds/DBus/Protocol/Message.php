<?php
declare(strict_types=1);

namespace Tmds\DBus\Protocol;

/**
 * Stub generated from .NET type Tmds.DBus.Protocol.Message
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Message
{
    /**
     * @var bool
     */
    public $IsBigEndian;

    /**
     * @var int
     */
    public $Serial;

    /**
     * @var \Tmds\DBus\Protocol\MessageFlags
     */
    public $MessageFlags;

    /**
     * @var \Tmds\DBus\Protocol\MessageType
     */
    public $MessageType;

    /**
     * @var int
     */
    public $UnixFdCount;

    /**
     * @var string
     */
    public $PathAsString;

    /**
     * @var string
     */
    public $InterfaceAsString;

    /**
     * @var string
     */
    public $MemberAsString;

    /**
     * @var string
     */
    public $ErrorNameAsString;

    /**
     * @var string
     */
    public $DestinationAsString;

    /**
     * @var string
     */
    public $SenderAsString;

    /**
     * @var string
     */
    public $SignatureAsString;

    /**
     * @var bool
     */
    public $PathIsSet;

    /**
     * @var bool
     */
    public $InterfaceIsSet;

    /**
     * @var bool
     */
    public $MemberIsSet;

    /**
     * @var bool
     */
    public $ErrorNameIsSet;

    /**
     * @var bool
     */
    public $DestinationIsSet;

    /**
     * @var bool
     */
    public $SenderIsSet;

    /**
     * @var bool
     */
    public $SignatureIsSet;

    /**
     * @return \Tmds\DBus\Protocol\Reader
     */
    public function GetBodyReader() {}

}
