<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.Operations
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Operations
{
    public const int Plus = 0;
    public const int Minus = 1;
    public const int LogicNegation = 2;
    public const int BitNegation = 3;
    public const int AtSign = 4;
    public const int Print = 5;
    public const int Clone = 6;
    public const int Match = 7;
    public const int BoolCast = 8;
    public const int Int8Cast = 9;
    public const int Int16Cast = 10;
    public const int Int32Cast = 11;
    public const int Int64Cast = 12;
    public const int UInt8Cast = 13;
    public const int UInt16Cast = 14;
    public const int UInt32Cast = 15;
    public const int UInt64Cast = 16;
    public const int DoubleCast = 17;
    public const int FloatCast = 18;
    public const int DecimalCast = 19;
    public const int StringCast = 20;
    public const int BinaryCast = 21;
    public const int UnicodeCast = 22;
    public const int ObjectCast = 23;
    public const int ArrayCast = 24;
    public const int UnsetCast = 25;
    public const int Xor = 26;
    public const int Or = 27;
    public const int And = 28;
    public const int BitOr = 29;
    public const int BitXor = 30;
    public const int BitAnd = 31;
    public const int Equal = 32;
    public const int NotEqual = 33;
    public const int Identical = 34;
    public const int NotIdentical = 35;
    public const int LessThan = 36;
    public const int GreaterThan = 37;
    public const int LessThanOrEqual = 38;
    public const int GreaterThanOrEqual = 39;
    public const int ShiftLeft = 40;
    public const int ShiftRight = 41;
    public const int Add = 42;
    public const int Sub = 43;
    public const int Mul = 44;
    public const int Div = 45;
    public const int Mod = 46;
    public const int Pow = 47;
    public const int Concat = 48;
    public const int Spaceship = 49;
    public const int Coalesce = 50;
    public const int ConcatN = 51;
    public const int List = 52;
    public const int Conditional = 53;
    public const int AssignRef = 54;
    public const int AssignValue = 55;
    public const int AssignAdd = 56;
    public const int AssignSub = 57;
    public const int AssignMul = 58;
    public const int AssignPow = 59;
    public const int AssignDiv = 60;
    public const int AssignMod = 61;
    public const int AssignAnd = 62;
    public const int AssignOr = 63;
    public const int AssignXor = 64;
    public const int AssignShiftLeft = 65;
    public const int AssignShiftRight = 66;
    public const int AssignAppend = 67;
    public const int AssignPrepend = 68;
    public const int AssignCoalesce = 69;
    public const int GlobalConstUse = 70;
    public const int ClassConstUse = 71;
    public const int PseudoConstUse = 72;
    public const int DirectVarUse = 73;
    public const int IndirectVarUse = 74;
    public const int DirectStaticFieldUse = 75;
    public const int IndirectStaticFieldUse = 76;
    public const int ItemUse = 77;
    public const int NullLiteral = 78;
    public const int BoolLiteral = 79;
    public const int IntLiteral = 80;
    public const int LongIntLiteral = 81;
    public const int DoubleLiteral = 82;
    public const int StringLiteral = 83;
    public const int BinaryStringLiteral = 84;
    public const int DirectCall = 85;
    public const int IndirectCall = 86;
    public const int DirectStaticCall = 87;
    public const int IndirectStaticCall = 88;
    public const int New = 89;
    public const int Array = 90;
    public const int InstanceOf = 91;
    public const int TypeOf = 92;
    public const int Inclusion = 93;
    public const int Isset = 94;
    public const int Empty = 95;
    public const int Eval = 96;
    public const int Exit = 97;
    public const int ShellCommand = 98;
    public const int IncDec = 99;
    public const int Yield = 100;
    public const int Throw = 101;
    public const int Parenthesis = 102;
    public const int Closure = 103;
    public const int ArrowFunc = 104;
}
