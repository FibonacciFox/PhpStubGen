<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\CodeGen;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.CodeGen.DynamicOperationFactory.CallSiteData
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class CallSiteData
{
    /**
     * @var \Pchp\CodeAnalysis\Symbols\FieldSymbol
     * CallSite_T.Target method.
     */
    public $Target;

    /**
     * @var \Pchp\CodeAnalysis\CodeGen\IPlace
     * CallSite_T field.
     */
    public $Place;

    /**
     * @var \Pchp\CodeAnalysis\Symbols\MethodSymbol
     * Gets CallSite.Create method.
     */
    public $CallSite_Create;

    /**
     * @method \Pchp\CodeAnalysis\Symbols\TypeSymbol EmitNameParam(\Pchp\CodeAnalysis\Symbols\TypeSymbol $value)
     */
    /**
     * @param \Pchp\CodeAnalysis\CodeGen\CodeGenerator $cg
     * @return void
     */
    public function Prepare($cg) {}

    /**
     * @return void
     */
    public function EmitLoadTarget() {}

    /**
     * @return void
     */
    public function EmitLoadCallsite() {}

    /**
     * @param \Pchp\CodeAnalysis\Symbols\TypeSymbol $receiverType
     * @return \Pchp\CodeAnalysis\Symbols\TypeSymbol
     */
    public function EmitTargetInstance($receiverType) {}

    /**
     * Emits new instance of wrapper with value. Returns wrapper.
     * @param \Pchp\CodeAnalysis\Symbols\NamedTypeSymbol $wrapper
     * @param \Microsoft\CodeAnalysis\ITypeSymbol $value
     * @return \Pchp\CodeAnalysis\Symbols\TypeSymbol
     */
    public function EmitWrapParam($wrapper, $value) {}

    /**
     * Template: <ctx>
     * @return void
     */
    public function EmitLoadContext() {}

    /**
     * If needed in runtime, emits caller type context. Template: new CallerTypeParam(RuntimeTypeHandle)
     * @return \Pchp\CodeAnalysis\Symbols\TypeSymbol
     */
    public function EmitCallerTypeParam() {}

    /**
     * Template: new TargetTypeParam(PhpTypeInfo)
     * @param \Pchp\CodeAnalysis\Semantics\IBoundTypeRef $tref
     * @return \Pchp\CodeAnalysis\Symbols\TypeSymbol
     */
    public function EmitTargetTypeParam($tref) {}

    /**
     * Template: new LateStaticTypeParam(PhpTypeInfo)
     * @param \Pchp\CodeAnalysis\Semantics\IBoundTypeRef $tref
     * @return \Pchp\CodeAnalysis\Symbols\TypeSymbol
     */
    public function EmitLateStaticTypeParam($tref) {}

    /**
     * Template: new NameParam{T}(STACK)
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $expr
     * @return \Pchp\CodeAnalysis\Symbols\TypeSymbol
     */
    public function EmitNameParam($expr) {}

    /**
     * Template: new UnpackingParam{T}(STACK)
     * @param \Pchp\CodeAnalysis\Symbols\TypeSymbol $value
     * @return \Pchp\CodeAnalysis\Symbols\TypeSymbol
     */
    public function EmitUnpackingParam($value) {}

}
