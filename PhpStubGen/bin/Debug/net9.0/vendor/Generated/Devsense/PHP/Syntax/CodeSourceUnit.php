<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.CodeSourceUnit
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Source unit from string representation of code.
 */
class CodeSourceUnit extends \Devsense\PHP\Syntax\SourceUnit
{
    /**
     * @var string
     */
    public $Code;

    /**
     * @var \Devsense\PHP\Syntax\Lexer\LexicalStates
     * Initial state of source code parser. Used by .
     */
    public $InitialState;

    /**
     * @return void
     */
    public function Close() {}

}
