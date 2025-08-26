<?php
declare(strict_types=1);

namespace System\ComponentModel;

/**
 * Stub generated from .NET type System.ComponentModel.MemberDescriptor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class MemberDescriptor
{
    /**
     * @var \System\ComponentModel\AttributeCollection
     */
    public $Attributes;

    /**
     * @var string
     */
    public $Category;

    /**
     * @var string
     */
    public $Description;

    /**
     * @var bool
     */
    public $IsBrowsable;

    /**
     * @var string
     */
    public $Name;

    /**
     * @var bool
     */
    public $DesignTimeOnly;

    /**
     * @var string
     */
    public $DisplayName;

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
