<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.PreprocessingSymbolInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PreprocessingSymbolInfo extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\IPreprocessingSymbol
     * The symbol that was referred to by the identifier, if any.
     */
    public $Symbol;

    /**
     * @var bool
     * Returns true if this preprocessing symbol is defined at the identifier position.
     */
    public $IsDefined;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param \Microsoft\CodeAnalysis\PreprocessingSymbolInfo $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
