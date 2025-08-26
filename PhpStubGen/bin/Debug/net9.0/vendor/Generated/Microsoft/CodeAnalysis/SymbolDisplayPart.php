<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SymbolDisplayPart
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A single element of a symbol description.  For example, a keyword, a punctuation character or a class name.
 */
class SymbolDisplayPart extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\SymbolDisplayPartKind
     * Gets the kind of this display part.
     */
    public $Kind;

    /**
     * @var \Microsoft\CodeAnalysis\ISymbol
     * Gets the symbol associated with this display part, if there is one. For example, the  associated with a class name.
     */
    public $Symbol;

    /**
     * Returns the string value of this symbol display part.
     * @return string
     */
    public function ToString() {}

}
