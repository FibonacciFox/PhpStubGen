<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.IStringLiteralValue
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IStringLiteralValue
{
    /**
     * @property bool $Contains8bitText Gets value indicating the string contains one or more 8bit characters that should not be encoded into UTF-16.
     */
    /**
     * Gets the  representation of the value, if possible.
     * @return string
     */
    public function ToString();

    /**
     * Gets the 8bit representation of the value, if possible.
     * @return array
     */
    public function ToBytes();

}
