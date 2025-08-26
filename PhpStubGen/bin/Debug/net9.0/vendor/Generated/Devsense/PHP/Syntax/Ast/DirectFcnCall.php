<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.DirectFcnCall
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DirectFcnCall extends \Devsense\PHP\Syntax\Ast\FunctionCall
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var \Devsense\PHP\Syntax\TranslatedQualifiedName
     * Complete translated name, contians translated, original and fallback names.
     */
    public $FullName;

    /**
     * @var \Devsense\PHP\Syntax\QualifiedName
     * Simple name for methods.
     */
    public $QualifiedName;

    /**
     * @var \Devsense\PHP\Text\Span
     */
    public $NameSpan;

    /**
     * @method \Devsense\PHP\Syntax\Ast\DirectFcnCall Create(\Devsense\PHP\Text\Span $span, \Devsense\PHP\Syntax\TranslatedQualifiedName $name, \Devsense\PHP\Syntax\Ast\CallSignature $signature, \Devsense\PHP\Syntax\Ast\Expression $isMemberOf)
     */
    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\TranslatedQualifiedName $name
     * @param \Devsense\PHP\Syntax\Ast\CallSignature $signature
     * @return \Devsense\PHP\Syntax\Ast\DirectFcnCall
     */
    public static function Create($span, $name, $signature) {}

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
