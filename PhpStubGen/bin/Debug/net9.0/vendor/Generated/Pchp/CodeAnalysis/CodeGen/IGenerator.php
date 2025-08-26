<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\CodeGen;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.CodeGen.IGenerator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a semantic element that can be emitted.
 */
interface IGenerator
{
    /**
     * Emits IL into the underlaying .
     * @param \Pchp\CodeAnalysis\CodeGen\CodeGenerator $cg
     * @return void
     */
    public function Generate($cg);

}
