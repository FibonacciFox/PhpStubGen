<?php
declare(strict_types=1);

namespace System\Diagnostics;

/**
 * Stub generated from .NET type System.Diagnostics.ActivityTagsCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ActivityTagsCollection
{
    /**
     * @var bool
     */
    public $IsReadOnly;

    /**
     * @var int
     */
    public $Count;

    /**
     * @param string $key
     * @param \System\Object $value
     * @return void
     */
    public function Add($key, $value) {}

    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @param string $key
     * @return bool
     */
    public function ContainsKey($key) {}

    /**
     * @param array $array
     * @param int $arrayIndex
     * @return void
     */
    public function CopyTo($array, $arrayIndex) {}

    /**
     * @return \System\Diagnostics\ActivityTagsCollection\Enumerator
     */
    public function GetEnumerator() {}

    /**
     * @param string $key
     * @return bool
     */
    public function Remove($key) {}

}
