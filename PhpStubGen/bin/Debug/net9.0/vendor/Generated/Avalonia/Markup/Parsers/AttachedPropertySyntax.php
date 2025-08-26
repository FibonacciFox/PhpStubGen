<?php
declare(strict_types=1);

namespace Avalonia\Markup\Parsers;

/**
 * Stub generated from .NET type Avalonia.Markup.Parsers.SelectorGrammar.AttachedPropertySyntax
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class AttachedPropertySyntax implements \Avalonia\Markup\Parsers\SelectorGrammar\ISyntax, \Avalonia\Markup\Parsers\SelectorGrammar\ITypeSyntax
{
    /**
     * @var string
     */
    public $Xmlns;

    /**
     * @var string
     */
    public $TypeName;

    /**
     * @var string
     */
    public $Property;

    /**
     * @var string
     */
    public $Value;

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return string
     */
    public function get_TypeName() {}

    /**
     * @param string $value
     * @return void
     */
    public function set_TypeName($value) {}

    /**
     * @return string
     */
    public function get_Xmlns() {}

    /**
     * @param string $value
     * @return void
     */
    public function set_Xmlns($value) {}

}
