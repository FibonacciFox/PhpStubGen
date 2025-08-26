<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpReply
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a reply to an event on the server
 */
class FtpReply extends \System\ValueType
{
    /**
     * @var \FluentFTP\FtpResponseType
     * The type of response received from the last command executed
     */
    public $Type;

    /**
     * @var string
     * The status code of the response
     */
    public $Code;

    /**
     * @var string
     * The message, if any, that the server sent with the response
     */
    public $Message;

    /**
     * @var string
     * Informational messages sent from the server
     */
    public $InfoMessages;

    /**
     * @var bool
     * General success or failure of the last command executed, by checking the FTP status code. 1xx, 2xx, 3xx indicate success and 4xx, 5xx are failures.
     */
    public $Success;

    /**
     * @var string
     * Gets the error message including any informational output that was sent by the server. Sometimes the final response line doesn't contain anything informative as to what was going on with the server. Instead it may send information messages so in an effort to give as meaningful as a response as possible the informational messages will be included in the error.
     */
    public $ErrorMessage;

}
