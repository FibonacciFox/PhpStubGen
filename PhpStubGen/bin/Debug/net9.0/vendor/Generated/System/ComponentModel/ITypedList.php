<?php
declare(strict_types=1);

namespace System\ComponentModel;

/**
 * Stub generated from .NET type System.ComponentModel.ITypedList
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ITypedList
{
    /**
     * @param array $listAccessors
     * @return string
     */
    public function GetListName($listAccessors);

    /**
     * @param array $listAccessors
     * @return \System\ComponentModel\PropertyDescriptorCollection
     */
    public function GetItemProperties($listAccessors);

}
