<?php
declare(strict_types=1);

namespace Devsense\PHP\Phar;

/**
 * Stub generated from .NET type Devsense.PHP.Phar.EntryKey
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class EntryKey extends \System\ValueType
{
    /**
     * @var string
     */
    public $Name;

    /**
     * @var bool
     */
    public $IsDir;

    /**
     * @method bool Equals(\Devsense\PHP\Phar\EntryKey $other)
     */
    /**
     * @param string $name
     * @return \Devsense\PHP\Phar\EntryKey
     */
    public static function File($name) {}

    /**
     * @param string $name
     * @return \Devsense\PHP\Phar\EntryKey
     */
    public static function Directory($name) {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return string
     */
    public function ToString() {}

}
