<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.PhpHash
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * PHP hash functions support.
 */
abstract class PhpHash
{
    /**
     * Get an array of available hashing algorithms. These names can be used in hash* functions, as the "algo" argument.
     * @return \Pchp\Core\PhpArray Zero-based indexed array of names of hashing algorithms.
     */
    public static function hash_algos() {}

    /**
     * @param \Pchp\Library\HashContext $context
     * @return \Pchp\Library\HashContext
     */
    public static function hash_copy($context) {}

    /**
     * @param string $algo
     * @param \Pchp\Library\PhpHash\HashInitOptions $options
     * @param array $key
     * @return \Pchp\Library\HashContext
     */
    public static function hash_init($algo, $options = null, $key = null) {}

    /**
     * @param \Pchp\Library\HashContext $context
     * @param array $data
     * @return bool
     */
    public static function hash_update($context, $data) {}

    /**
     * @param \Pchp\Library\HashContext $context
     * @param bool $raw_output
     * @return \Pchp\Core\PhpString
     */
    public static function hash_final($context, $raw_output = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Library\HashContext $context
     * @param string $filename
     * @param \Pchp\Core\PhpResource $stream_context
     * @return bool
     */
    public static function hash_update_file($ctx, $context, $filename, $stream_context = null) {}

    /**
     * @param \Pchp\Library\HashContext $context
     * @param \Pchp\Core\PhpResource $handle
     * @param int $length
     * @return int
     */
    public static function hash_update_stream($context, $handle, $length = null) {}

    /**
     * @param string $algo
     * @param array $data
     * @param bool $raw_output
     * @return \Pchp\Core\PhpString
     */
    public static function hash($algo, $data, $raw_output = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $algo
     * @param string $filename
     * @param bool $raw_output
     * @return \Pchp\Core\PhpString
     */
    public static function hash_file($ctx, $algo, $filename, $raw_output = null) {}

    /**
     * @param string $algo
     * @param array $data
     * @param array $key
     * @param bool $raw_output
     * @return \Pchp\Core\PhpString
     */
    public static function hash_hmac($algo, $data, $key, $raw_output = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $algo
     * @param string $filename
     * @param array $key
     * @param bool $raw_output
     * @return \Pchp\Core\PhpString
     */
    public static function hash_hmac_file($ctx, $algo, $filename, $key, $raw_output = null) {}

    /**
     * Compares two strings using the same time whether they're equal or not.
     * @param string $known_string
     * @param string $user_string
     * @return bool
     */
    public static function hash_equals($known_string, $user_string) {}

    /**
     * Generate a PBKDF2 key derivation of a supplied password.
     * @param string $algo
     * @param array $password
     * @param array $salt
     * @param int $iterations
     * @param int $length
     * @param bool $raw_output
     * @return \Pchp\Core\PhpString
     */
    public static function hash_pbkdf2($algo, $password, $salt, $iterations, $length = null, $raw_output = null) {}

}
