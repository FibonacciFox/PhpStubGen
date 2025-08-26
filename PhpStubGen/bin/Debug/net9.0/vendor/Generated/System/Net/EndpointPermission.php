<?php
declare(strict_types=1);

namespace System\Net;

/**
 * Stub generated from .NET type System.Net.EndpointPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines an endpoint that is authorized by a  instance.
 */
class EndpointPermission
{
    /**
     * @var string
     * Gets the DNS host name or IP address of the server that is associated with this endpoint.
     */
    public $Hostname;

    /**
     * @var int
     * Gets the network port number that is associated with this endpoint.
     */
    public $Port;

    /**
     * @var \System\Net\TransportType
     * Gets the transport type that is associated with this endpoint.
     */
    public $Transport;

    /**
     * Determines whether the specified  is equal to the current .
     * @param \System\Object $obj The  to compare with the current .
     * @return bool if the specified  is equal to the current ; otherwise, .
     */
    public function Equals($obj) {}

    /**
     * Serves as a hash function for a particular type.
     * @return int A hash code for the current .
     */
    public function GetHashCode() {}

}
