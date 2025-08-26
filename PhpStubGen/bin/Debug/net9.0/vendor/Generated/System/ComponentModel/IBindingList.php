<?php
declare(strict_types=1);

namespace System\ComponentModel;

/**
 * Stub generated from .NET type System.ComponentModel.IBindingList
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IBindingList extends \System\Collections\IList
{
    /**
     * @property bool $AllowNew
     * @property bool $AllowEdit
     * @property bool $AllowRemove
     * @property bool $SupportsChangeNotification
     * @property bool $SupportsSearching
     * @property bool $SupportsSorting
     * @property bool $IsSorted
     * @property \System\ComponentModel\PropertyDescriptor $SortProperty
     * @property \System\ComponentModel\ListSortDirection $SortDirection
     * @property \Pchp\Core\ClrEvent $ListChanged
     */
    /**
     * @return \System\Object
     */
    public function AddNew();

    /**
     * @param \System\ComponentModel\PropertyDescriptor $property
     * @return void
     */
    public function AddIndex($property);

    /**
     * @param \System\ComponentModel\PropertyDescriptor $property
     * @param \System\ComponentModel\ListSortDirection $direction
     * @return void
     */
    public function ApplySort($property, $direction);

    /**
     * @param \System\ComponentModel\PropertyDescriptor $property
     * @param \System\Object $key
     * @return int
     */
    public function Find($property, $key);

    /**
     * @param \System\ComponentModel\PropertyDescriptor $property
     * @return void
     */
    public function RemoveIndex($property);

    /**
     * @return void
     */
    public function RemoveSort();

}
