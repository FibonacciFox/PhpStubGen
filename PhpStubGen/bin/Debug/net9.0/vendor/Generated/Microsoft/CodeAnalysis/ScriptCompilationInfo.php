<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.ScriptCompilationInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ScriptCompilationInfo
{
    /**
     * @var \System\Type
     */
    public $ReturnType;

    /**
     * @var \System\Type
     */
    public $GlobalsType;

    /**
     * @var \Microsoft\CodeAnalysis\Compilation
     */
    public $PreviousScriptCompilation;

    /**
     * @param \Microsoft\CodeAnalysis\Compilation $compilation
     * @return \Microsoft\CodeAnalysis\ScriptCompilationInfo
     */
    public function WithPreviousScriptCompilation($compilation) {}

}
