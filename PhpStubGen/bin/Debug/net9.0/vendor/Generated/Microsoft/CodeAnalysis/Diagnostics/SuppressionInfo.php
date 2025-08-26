<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.SuppressionInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains information about the source of diagnostic suppression.
 */
class SuppressionInfo
{
    /**
     * @var string
     * of the suppressed diagnostic.
     */
    public $Id;

    /**
     * @var \Microsoft\CodeAnalysis\AttributeData
     * If the diagnostic was suppressed by an attribute, then returns that attribute. Otherwise, returns null.
     */
    public $Attribute;

}
