<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.IPhpExpression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Abstract PHP expression semantic.
 */
interface IPhpExpression extends \Pchp\CodeAnalysis\Semantics\IPhpOperation
{
    /**
     * @property \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $TypeRefMask Analysed type information. The type is bound to a  associated with containing routine.
     * @property \Pchp\CodeAnalysis\Semantics\BoundAccess $Access The way the expression is accessed. May specify an additional operation or conversion. May specify the type that the expression will be converted to.
     * @property bool $RequiresContext Whether the expression needs current Context to be evaluated. If not, the expression can be evaluated in compile time or in app context.
     * @property bool $IsDeeplyCopied Decides whether an expression represented by this operation should be copied if it is passed by value (assignment, return).
     */
}
