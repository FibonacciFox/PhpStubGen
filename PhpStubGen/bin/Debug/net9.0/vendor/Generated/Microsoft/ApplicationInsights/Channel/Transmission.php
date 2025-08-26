<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Channel;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Channel.Transmission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implements an asynchronous transmission of data to an HTTP POST endpoint.
 */
class Transmission
{
    /**
     * @var \System\Uri
     * Gets the Address of the endpoint to which transmission will be sent.
     */
    public $EndpointAddress;

    /**
     * @var array
     * Gets the content of the transmission.
     */
    public $Content;

    /**
     * @var string
     * Gets the content's type of the transmission.
     */
    public $ContentType;

    /**
     * @var string
     * Gets the encoding method of the transmission.
     */
    public $ContentEncoding;

    /**
     * @var \System\TimeSpan
     * Gets a timeout value for the transmission.
     */
    public $Timeout;

    /**
     * @var string
     * Gets an id of the transmission.
     */
    public $Id;

}
