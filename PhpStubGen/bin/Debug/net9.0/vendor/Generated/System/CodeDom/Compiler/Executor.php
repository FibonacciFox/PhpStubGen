<?php
declare(strict_types=1);

namespace System\CodeDom\Compiler;

/**
 * Stub generated from .NET type System.CodeDom.Compiler.Executor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides command execution functions for invoking compilers. This class cannot be inherited.
 */
abstract class Executor
{
    /**
     * Executes the command using the specified temporary files and waits for the call to return.
     * @param string $cmd The command to execute.
     * @param \System\CodeDom\Compiler\TempFileCollection $tempFiles A  with which to manage and store references to intermediate files generated during compilation.
     * @return void
     */
    public static function ExecWait($cmd, $tempFiles) {}

}
