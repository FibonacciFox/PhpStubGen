<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.TransformChain
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines an ordered list of  objects that is applied to unsigned content prior to digest calculation.
 */
class TransformChain
{
    /**
     * @var int
     * Gets the number of transforms in the  object.
     */
    public $Count;

    /**
     * Adds a transform to the list of transforms to be applied to the unsigned content prior to digest calculation.
     * @param \System\Security\Cryptography\Xml\Transform $transform The transform to add to the list of transforms.
     * @return void
     */
    public function Add($transform) {}

    /**
     * Returns an enumerator of the transforms in the  object.
     * @return \System\Collections\IEnumerator An enumerator of the transforms in the  object.
     */
    public function GetEnumerator() {}

}
