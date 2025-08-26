<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.AttributeElement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents attribute.
 */
class AttributeElement extends \Devsense\PHP\Syntax\Ast\LangElement implements \Devsense\PHP\Syntax\Ast\IAttributeElement
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeRef
     * Attribute class reference.
     */
    public $ClassRef;

    /**
     * @var \Devsense\PHP\Syntax\Ast\CallSignature
     * Attribute arguments.
     */
    public $CallSignature;

    /**
     * Visits the corresponding visitor method.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor) {}

    /**
     * @return \Devsense\PHP\Syntax\Ast\TypeRef
     */
    public function get_ClassRef() {}

    /**
     * @return \Devsense\PHP\Syntax\Ast\CallSignature
     */
    public function get_CallSignature() {}

}
