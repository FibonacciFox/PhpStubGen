<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SuppressionDescriptor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a description about a programmatic suppression of a  by a .
 */
class SuppressionDescriptor
{
    /**
     * @var string
     * An unique identifier for the suppression.
     */
    public $Id;

    /**
     * @var string
     * Identifier of the suppressed diagnostic, i.e. .
     */
    public $SuppressedDiagnosticId;

    /**
     * @var \Microsoft\CodeAnalysis\LocalizableString
     * A localizable justification about the suppression.
     */
    public $Justification;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param \Microsoft\CodeAnalysis\SuppressionDescriptor $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
