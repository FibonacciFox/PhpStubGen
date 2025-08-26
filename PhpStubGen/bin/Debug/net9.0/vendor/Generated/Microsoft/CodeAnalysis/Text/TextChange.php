<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Text;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Text.TextChange
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes a single change when a particular span is replaced with a new text.
 */
class TextChange extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\Text\TextSpan
     * The original span of the changed text.
     */
    public $Span;

    /**
     * @var string
     * The new text.
     */
    public $NewText;

    /**
     * @method bool Equals(\Microsoft\CodeAnalysis\Text\TextChange $other)
     */
    /**
     * Provides a string representation for .
     * @return string
     */
    public function ToString() {}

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
