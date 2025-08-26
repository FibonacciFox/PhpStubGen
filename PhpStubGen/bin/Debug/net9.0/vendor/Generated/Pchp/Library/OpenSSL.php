<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.OpenSSL
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * PHP openssl support.
 */
abstract class OpenSSL
{
    /**
     * Gets the last error from the openSSL functions. Error messages are queued, so this function should be called multiple times to collect all of the information. The last error will be the most recent one.
     * @param \Pchp\Core\Context $ctx
     * @return string
     */
    public static function openssl_error_string($ctx) {}

    /**
     * Takes a raw or base64 encoded string and decrypts it using a given method and key.
     * @param \Pchp\Core\Context $ctx Context of the script.
     * @param \Pchp\Core\PhpString $data The encrypted message to be decrypted.
     * @param string $method The cipher method. For a list of available cipher methods, use openssl_get_cipher_methods().
     * @param array $key The key.
     * @param \Pchp\Library\OpenSSL\Options $options options can be one of , .
     * @param array $iv A non-NULL Initialization Vector.
     * @param string $tag The authentication tag in AEAD cipher mode. If it is incorrect, the authentication fails and the function returns FALSE.
     * @param string $aad Additional authentication data.
     * @return string The decrypted string on success or FALSE on failure.
     */
    public static function openssl_decrypt($ctx, $data, $method, $key, $options, $iv, $tag = null, $aad = null) {}

    /**
     * Encrypts given data with given method and key, returns a raw or base64 encoded string
     * @param \Pchp\Core\Context $ctx Context of the script.
     * @param array $data The plaintext message data to be encrypted.
     * @param string $method The cipher method. For a list of available cipher methods, use openssl_get_cipher_methods().
     * @param array $key The key.
     * @param \Pchp\Library\OpenSSL\Options $options options is a bitwise disjunction of the flags  and .
     * @param array $iv A non-NULL Initialization Vector.
     * @param string $tag The authentication tag passed by reference when using AEAD cipher mode (GCM or CCM).
     * @param string $aad Additional authentication data.
     * @param int $tag_length The length of the authentication tag. Its value can be between 4 and 16 for GCM mode.
     * @return \Pchp\Core\PhpString Returns the encrypted string on success or FALSE on failure.
     */
    public static function openssl_encrypt($ctx, $data, $method, $key, $options, $iv, $tag = null, $aad = null, $tag_length = null) {}

    /**
     * Gets the cipher initialization vector (iv) length.
     * @param string $method The cipher method, see openssl_get_cipher_methods() for a list of potential values.
     * @return int Returns the cipher length on success, or FALSE on failure.
     */
    public static function openssl_cipher_iv_length($method) {}

    /**
     * Gets a list of available cipher methods.
     * @param bool $aliases Set to TRUE if cipher aliases should be included within the returned array.
     * @return \Pchp\Core\PhpArray An array of available cipher methods.
     */
    public static function openssl_get_cipher_methods($aliases = null) {}

    /**
     * Generate a pseudo-random string of bytes.
     * @param int $length The length of the desired string of bytes. Must be a positive integer.
     * @return \Pchp\Core\PhpString Returns the generated string of bytes on success, or FALSE on failure.
     */
    public static function openssl_random_pseudo_bytes($length) {}

    /**
     * Computes a digest hash value for the given data using a given method, and returns a raw or binhex encoded string.
     * @param array $data The data.
     * @param string $method The digest method to use, e.g. "sha256", see openssl_get_md_methods() for a list of available digest methods.
     * @param bool $raw_output Setting to TRUE will return as raw output data, otherwise the return value is binhex encoded.
     * @return \Pchp\Core\PhpString Returns the digested hash value on success or FALSE on failure.
     */
    public static function openssl_digest($data, $method, $raw_output = null) {}

    /**
     * Gets a list of available digest methods.
     * @param bool $aliases Set to TRUE if digest aliases should be included within the returned array.
     * @return \Pchp\Core\PhpArray An array of available digest methods.
     */
    public static function openssl_get_md_methods($aliases = null) {}

    /**
     * Parses the certificate supplied by x509certdata and returns a resource identifier for it.
     * @param \Pchp\Core\Context $ctx Context of the script.
     * @param \Pchp\Core\PhpValue $x509certdata Path to file with PEM encoded certificate or a string containing the content of a certificate or X509Resource
     * @return \Pchp\Library\OpenSSL\X509Resource Returns a resource identifier on success or FALSE on failure.
     */
    public static function openssl_x509_read($ctx, $x509certdata) {}

    /**
     * Stores x509 into a file named by outfilename in a PEM encoded format.
     * @param \Pchp\Core\Context $ctx Context of the script.
     * @param \Pchp\Core\PhpValue $x509 Path to file with PEM encoded certificate or a string containing the content of a certificate or X509Resource
     * @param string $outfilename Path to the output file.
     * @param bool $notext The optional parameter notext affects the verbosity of the output; if it is FALSE, then additional human-readable information is included in the output. The default value of notext is TRUE.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function openssl_x509_export_to_file($ctx, $x509, $outfilename, $notext = null) {}

    /**
     * Calculates the fingerprint, or digest, of a given X.509 certificate
     * @param \Pchp\Core\Context $ctx Context of the script.
     * @param \Pchp\Core\PhpValue $x509 Path to file with PEM encoded certificate or a string containing the content of a certificate or X509Resource
     * @param string $hash_algorithm The digest method or hash algorithm to use, e.g. "sha256", one of openssl_get_md_methods().
     * @param bool $raw_output When set to TRUE, outputs raw binary data. FALSE outputs lowercase hexits.
     * @return \Pchp\Core\PhpString Returns a string containing the calculated certificate fingerprint as lowercase hexits unless raw_output is set to TRUE in which case the raw binary representation of the message digest is returned.
     */
    public static function openssl_x509_fingerprint($ctx, $x509, $hash_algorithm = null, $raw_output = null) {}

    /**
     * Frees the certificate associated with the specified x509cert resource from memory.
     * @param \Pchp\Core\PhpResource $x509cert
     * @return void
     */
    public static function openssl_x509_free($x509cert) {}

    /**
     * @param \Pchp\Core\PhpArray $configargs
     * @return \Pchp\Library\OpenSSL\OpenSSLKeyResource
     */
    public static function openssl_pkey_new($configargs = null) {}

}
