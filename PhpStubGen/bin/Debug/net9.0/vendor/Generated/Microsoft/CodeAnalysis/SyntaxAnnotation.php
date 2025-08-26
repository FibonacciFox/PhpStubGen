<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SyntaxAnnotation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A SyntaxAnnotation is used to annotate syntax elements with additional information.  Since syntax elements are immutable, annotating them requires creating new instances of them with the annotations attached.
 */
class SyntaxAnnotation implements \Roslyn\Utilities\IObjectWritable
{
    /**
     * @var \Microsoft\CodeAnalysis\SyntaxAnnotation
     * A predefined syntax annotation that indicates whether the syntax element has elastic trivia.
     */
    public static $ElasticAnnotation;

    /**
     * @var string
     */
    public $Kind;

    /**
     * @var string
     */
    public $Data;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param \Microsoft\CodeAnalysis\SyntaxAnnotation $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \Roslyn\Utilities\ObjectWriter $writer
     * @return void
     */
    public function WriteTo($writer) {}

    /**
     * @return bool
     */
    public function get_ShouldReuseInSerialization() {}

}
