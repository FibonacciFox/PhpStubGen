<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.finfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class provides an object oriented interface into the fileinfo functions.
 */
class finfo
{
    /**
     * @param int $options
     * @param string $magic_file
     * @return void
     */
    public function __construct($options = null, $magic_file = null) {}

    /**
     * @param array $string
     * @param int $options
     * @param \Pchp\Core\PhpResource $context
     * @return string
     */
    public function buffer($string = null, $options = null, $context = null) {}

    /**
     * @param string $filename
     * @param int $options
     * @param \Pchp\Core\PhpResource $context
     * @return string
     */
    public function file($filename, $options = null, $context = null) {}

    /**
     * @param int $options
     * @return bool
     */
    public function set_flags($options) {}

}
