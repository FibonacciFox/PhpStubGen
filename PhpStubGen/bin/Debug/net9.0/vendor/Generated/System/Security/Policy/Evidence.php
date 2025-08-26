<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.Evidence
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Evidence implements \System\Collections\ICollection
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @var bool
     */
    public $IsReadOnly;

    /**
     * @var bool
     */
    public $IsSynchronized;

    /**
     * @var bool
     */
    public $Locked;

    /**
     * @var \System\Object
     */
    public $SyncRoot;

    /**
     * @param \System\Object $id
     * @return void
     */
    public function AddAssembly($id) {}

    /**
     * @param \System\Object $id
     * @return void
     */
    public function AddHost($id) {}

    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @return \System\Security\Policy\Evidence
     */
    public function Clone() {}

    /**
     * @param \System\Array $array
     * @param int $index
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * @return \System\Collections\IEnumerator
     */
    public function GetAssemblyEnumerator() {}

    /**
     * @return \System\Collections\IEnumerator
     */
    public function GetEnumerator() {}

    /**
     * @return \System\Collections\IEnumerator
     */
    public function GetHostEnumerator() {}

    /**
     * @param \System\Security\Policy\Evidence $evidence
     * @return void
     */
    public function Merge($evidence) {}

    /**
     * @param \System\Type $t
     * @return void
     */
    public function RemoveType($t) {}

    /**
     * @return int
     */
    public function get_Count() {}

    /**
     * @return \System\Object
     */
    public function get_SyncRoot() {}

    /**
     * @return bool
     */
    public function get_IsSynchronized() {}

}
