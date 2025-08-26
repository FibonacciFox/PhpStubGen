<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.IFunctionDeclaration
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A function/method/lambda declaration.
 */
interface IFunctionDeclaration extends \Devsense\PHP\Syntax\Ast\ILangElement
{
    /**
     * @property \Devsense\PHP\Syntax\Ast\Signature $Signature Function signature.
     * @property \Devsense\PHP\Syntax\Ast\TypeRef $ReturnType Return type if present.
     * @property \Devsense\PHP\Syntax\Ast\ILangElement $Body Function body. Is either a block statement (function, method, closure) or an expression (arrow func).
     */
}
