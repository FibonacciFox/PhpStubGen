<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class representing a statement semantic.
 */
abstract class BoundStatement extends \Pchp\CodeAnalysis\Semantics\BoundOperation implements \Pchp\CodeAnalysis\CodeGen\IGenerator, \Pchp\CodeAnalysis\Semantics\IPhpStatement
{
    /**
     * @var bool
     */
    public $IsInvalid;

    /**
     * @var \Devsense\PHP\Syntax\Ast\LangElement
     */
    public $PhpSyntax;

    /**
     * Emits IL into the underlaying .
     * @param \Pchp\CodeAnalysis\CodeGen\CodeGenerator $cg
     * @return void
     */
    public function Generate($cg) {}

}
