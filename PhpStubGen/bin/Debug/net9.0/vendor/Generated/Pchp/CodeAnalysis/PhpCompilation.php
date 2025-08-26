<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.PhpCompilation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PhpCompilation extends \Microsoft\CodeAnalysis\Compilation
{
    /**
     * @var \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public $Options;

    /**
     * @var bool
     * Returns true if this is a case sensitive compilation, false otherwise.  Case sensitivity affects compilation features such as name lookup as well as choosing what names to emit when there are multiple different choices (for example between a virtual method and an override).
     */
    public $IsCaseSensitive;

    /**
     * @var string
     */
    public $Language;

    /**
     * Create a duplicate of this compilation with different symbol instances.
     * @return \Pchp\CodeAnalysis\PhpCompilation
     */
    public function Clone() {}

    /**
     * @param \Pchp\CodeAnalysis\PhpCompilationOptions $options
     * @return \Pchp\CodeAnalysis\PhpCompilation
     */
    public function WithPhpOptions($options) {}

    /**
     * @param \System\Version $langVersion
     * @return \Pchp\CodeAnalysis\PhpCompilation
     */
    public function WithLangVersion($langVersion) {}

    /**
     * @param string $name
     * @param \Microsoft\CodeAnalysis\SymbolFilter $filter
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return bool
     */
    public function ContainsSymbolsWithName($name, $filter = null, $cancellationToken = null) {}

    /**
     * PHP has a different semantic of explicit conversions, try to resolve explicit conversion first.
     * @param \Microsoft\CodeAnalysis\ITypeSymbol $source
     * @param \Microsoft\CodeAnalysis\ITypeSymbol $destination
     * @return \Microsoft\CodeAnalysis\Operations\CommonConversion
     */
    public function ClassifyExplicitConversion($source, $destination) {}

    /**
     * @param \Microsoft\CodeAnalysis\ITypeSymbol $source
     * @param \Microsoft\CodeAnalysis\ITypeSymbol $destination
     * @return \Microsoft\CodeAnalysis\Operations\CommonConversion
     */
    public function ClassifyCommonConversion($source, $destination) {}

}
