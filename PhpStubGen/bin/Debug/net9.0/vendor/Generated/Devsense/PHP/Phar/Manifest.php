<?php
declare(strict_types=1);

namespace Devsense\PHP\Phar;

/**
 * Stub generated from .NET type Devsense.PHP.Phar.Manifest
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Manifest
{
    /**
     * @var \System\Version
     */
    public $ManifestVersion;

    /**
     * @param string $name
     * @return \Devsense\PHP\Phar\Entry
     */
    public function GetFileEntry($name) {}

    /**
     * @param \System\IO\BinaryReader $reader
     * @return \Devsense\PHP\Phar\Manifest
     */
    public static function Create($reader) {}

    /**
     * @return \Devsense\PHP\Phar\Manifest
     */
    public static function CreateEmpty() {}

}
