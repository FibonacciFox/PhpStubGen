<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.IBlockStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A block of statements enclosed in either curly braces or corresponding begin/end keywords.
 */
interface IBlockStatement extends \Devsense\PHP\Syntax\Ast\IStatement
{
    /**
     * @property \Devsense\PHP\Syntax\Tokens $OpeningToken A token that introduces the block. Can be {, 0 or :. The block start position corresponds to this token.
     * @property \Devsense\PHP\Syntax\Tokens $ClosingToken A token that closes the block. Can be }, 0 or and END* token. The block end position corresponds to this token.
     */
}
