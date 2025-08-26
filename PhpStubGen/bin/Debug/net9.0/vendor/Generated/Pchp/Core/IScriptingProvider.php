<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.Context.IScriptingProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides dynamic scripts compilation in current context.
 */
interface IScriptingProvider
{
    /**
     * Gets compiled code.
     * @param \Pchp\Core\Context\ScriptOptions $options Compilation options.
     * @param string $code Script source code.
     * @return \Pchp\Core\Context\IScript Compiled script instance.
     */
    public function CreateScript($options, $code);

}
