<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpHash
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a computed hash of an object on the FTP server. See the following link for more information: http://tools.ietf.org/html/draft-bryan-ftpext-hash-02
 */
class FtpHash
{
    /**
     * @var \FluentFTP\FtpHashAlgorithm
     * Gets the algorithm that was used to compute the hash
     */
    public $Algorithm;

    /**
     * @var string
     * Gets the computed hash returned by the server
     */
    public $Value;

    /**
     * @var bool
     * Gets a value indicating if this object represents a valid hash response from the server.
     */
    public $IsValid;

    /**
     * @method bool Verify(\System\IO\Stream $istream)
     */
    /**
     * Computes the hash for the specified file and compares it to the value in this object. CRC hashes are not supported because there is no built-in support in the .net framework and a CRC implementation exceeds the scope of this project. If you attempt to call this on a CRC hash a  will be thrown.
     * @param string $file The file to compute the hash for
     * @return bool True if the computed hash matches what's stored in this object.
     */
    public function Verify($file) {}

}
