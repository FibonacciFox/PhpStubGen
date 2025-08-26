<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.Suppression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Programmatic suppression of a  by a .
 */
class Suppression extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\SuppressionDescriptor
     * Descriptor for this suppression.
     */
    public $Descriptor;

    /**
     * @var \Microsoft\CodeAnalysis\Diagnostic
     * Diagnostic suppressed by this suppression.
     */
    public $SuppressedDiagnostic;

    /**
     * @method bool Equals(\Microsoft\CodeAnalysis\Diagnostics\Suppression $other)
     */
    /**
     * Creates a suppression of a  with the given .
     * @param \Microsoft\CodeAnalysis\SuppressionDescriptor $descriptor Descriptor for the suppression, which must be from for the  creating this suppression.
     * @param \Microsoft\CodeAnalysis\Diagnostic $suppressedDiagnostic to be suppressed, which must be from for the suppression context in which this suppression is being created.
     * @return \Microsoft\CodeAnalysis\Diagnostics\Suppression
     */
    public static function Create($descriptor, $suppressedDiagnostic) {}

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
