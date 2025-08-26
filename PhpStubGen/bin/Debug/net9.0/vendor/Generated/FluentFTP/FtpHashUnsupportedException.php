<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpHashUnsupportedException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Exception is thrown when the required hash algorithm is unsupported by the server.
 */
class FtpHashUnsupportedException extends \FluentFTP\FtpException
{
    /**
     * @var \FluentFTP\FtpHashAlgorithm
     * Gets the unsupported hash algorithm
     */
    public $Algorithm;

}
