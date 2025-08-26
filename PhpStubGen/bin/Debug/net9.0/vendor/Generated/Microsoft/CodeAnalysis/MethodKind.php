<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.MethodKind
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Enumeration for possible kinds of method symbols.
 */
class MethodKind
{
    public const int AnonymousFunction = 0;
    public const int LambdaMethod = 0;
    public const int Constructor = 1;
    public const int Conversion = 2;
    public const int DelegateInvoke = 3;
    public const int Destructor = 4;
    public const int EventAdd = 5;
    public const int EventRaise = 6;
    public const int EventRemove = 7;
    public const int ExplicitInterfaceImplementation = 8;
    public const int UserDefinedOperator = 9;
    public const int Ordinary = 10;
    public const int PropertyGet = 11;
    public const int PropertySet = 12;
    public const int ReducedExtension = 13;
    public const int StaticConstructor = 14;
    public const int SharedConstructor = 14;
    public const int BuiltinOperator = 15;
    public const int DeclareMethod = 16;
    public const int LocalFunction = 17;
    public const int FunctionPointerSignature = 18;
}
