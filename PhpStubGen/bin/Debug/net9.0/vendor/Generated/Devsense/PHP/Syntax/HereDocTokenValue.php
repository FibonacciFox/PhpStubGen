<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Lexer.HereDocTokenValue
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Annotates  and  tokens semantic value.
 */
class HereDocTokenValue
{
    /**
     * @var string
     */
    public $Label;

    /**
     * @var string
     */
    public $Indentation;

    /**
     * @return \Devsense\PHP\Syntax\Lexer\HereDocTokenValue
     */
    public function Clone() {}

    /**
     * @param string $indentation
     * @return \Devsense\PHP\Syntax\Lexer\HereDocTokenValue
     */
    public function WithIndentation($indentation) {}

    /**
     * @param \Devsense\PHP\Syntax\Lexer\HereDocTokenValue $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
