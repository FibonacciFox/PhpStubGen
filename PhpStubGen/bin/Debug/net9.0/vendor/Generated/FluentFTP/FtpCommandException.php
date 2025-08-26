<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpCommandException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Exception triggered on FTP command failures
 */
class FtpCommandException extends \FluentFTP\FtpException
{
    /**
     * @var string
     * Gets the completion code associated with the response
     */
    public $CompletionCode;

    /**
     * @var \FluentFTP\FtpResponseType
     * The type of response received from the last command executed
     */
    public $ResponseType;

}
