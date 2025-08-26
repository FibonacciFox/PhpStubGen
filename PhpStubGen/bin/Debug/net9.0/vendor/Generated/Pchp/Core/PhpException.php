<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides standard PHP errors.
 */
abstract class PhpException
{
    /**
     * @var \Pchp\Core\ClrEvent
     * An event raised when a PHP error occurs.
     * Use: $hook = $this->OnError->add(callable $callback);
     */
    public static $OnError;

    /**
     * @method \System\Exception ErrorException(string $formatstring, string $arg1)
     * @method \System\Exception ErrorException(string $formatstring, string $arg1, string $arg2)
     * @method \System\Exception TypeErrorException(string $message)
     * @method void Throw(\Pchp\Core\PhpError $error, string $formatString, string $arg0)
     * @method void Throw(\Pchp\Core\PhpError $error, string $formatString, string $arg0, string $arg1)
     * @method void Throw(\Pchp\Core\PhpError $error, string $formatString, array $args)
     * @method void InvalidArgument(string $argument, string $message)
     */
    /**
     * @param string $message
     * @return \System\Exception
     */
    public static function ErrorException($message) {}

    /**
     * @return \System\Exception
     */
    public static function TypeErrorException() {}

    /**
     * @param string $message
     * @return \System\Exception
     */
    public static function ArgumentCountErrorException($message) {}

    /**
     * @param string $message
     * @return \System\Exception
     */
    public static function AssertionErrorException($message) {}

    /**
     * Triggers the error by passing it to the user handler first ( and then to the internal handler (.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpError $error
     * @param string $message
     * @return void
     */
    public static function TriggerError($ctx, $error, $message) {}

    /**
     * @param \Pchp\Core\PhpError $error
     * @param string $message
     * @return void
     */
    public static function Throw($error, $message) {}

    /**
     * Invokes configured error event handlers on .
     * @param \Pchp\Core\PhpError $error
     * @param string $message
     * @return void
     */
    public static function NotifiyOnError($error, $message) {}

    /**
     * Invalid argument error.
     * @param string $argument The name of the argument being invalid.
     * @return void
     */
    public static function InvalidArgument($argument) {}

    /**
     * An argument violates a type hint.
     * @param string $argName The name of the argument.
     * @param string $typeName The name of the hinted type.
     * @return void
     */
    public static function InvalidArgumentType($argName, $typeName) {}

    /**
     * Argument null error. Thrown when argument can't be null but it is.
     * @param string $argument The name of the argument.
     * @return void
     */
    public static function ArgumentNull($argument) {}

    /**
     * Outputs warning: Illegal offset type.
     * @return void
     */
    public static function IllegalOffsetType() {}

    /**
     * Outputs error: Undefined offset ({0}).
     * @param \Pchp\Core\IntStringKey $key
     * @return void
     */
    public static function UndefinedOffset($key) {}

    /**
     * Argument type mismatch error.
     * @param \System\Object $value
     * @param int $arg
     * @return void
     */
    public static function ThrowIfArgumentNull($value, $arg) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \System\RuntimeTypeHandle $callerCtx
     * @param \Pchp\Core\PhpValue $value
     * @param bool $nullAllowed
     * @param int $arg
     * @return void
     */
    public static function ThrowIfArgumentNotCallable($ctx, $callerCtx, $value, $nullAllowed, $arg) {}

    /**
     * The value of an argument is not invalid but unsupported.
     * @param string $argument The argument which value is unsupported.
     * @param \System\Object $value The value which is unsupported.
     * @return void
     */
    public static function ArgumentValueNotSupported($argument, $value) {}

    /**
     * Emitted to a library function call which has invalid actual argument count.
     * @param string $typeName
     * @param string $methodName
     * @return void
     */
    public static function InvalidArgumentCount($typeName, $methodName) {}

    /**
     * @param string $function
     * @param int $actual
     * @param int $expected
     * @return void
     */
    public static function TooFewArguments($function, $actual, $expected) {}

    /**
     * Emitted to the foreach statement if the variable to be enumerated doesn't implement the  interface.
     * @return void
     */
    public static function InvalidForeachArgument() {}

    /**
     * Emitted to the function call if an argument cannot be implicitly casted.
     * @param string $argument The argument name which is casted.
     * @param string $targetType The type to which is casted.
     * @param string $functionName The name of the function called.
     * @return void
     */
    public static function InvalidImplicitCast($argument, $targetType, $functionName) {}

    /**
     * Called function is not supported.
     * @param string $function Not supported function name.
     * @return void
     */
    public static function FunctionNotSupported($function) {}

    /**
     * Called function is not supported.
     * @param string $function Not supported function name.
     * @return void
     */
    public static function FunctionDeprecated($function) {}

    /**
     * Call to a member function () on a non-object.
     * @param string $methodName The method name.
     * @return void
     */
    public static function MethodOnNonObject($methodName) {}

    /**
     * new Error("Call to undefined function {}()")
     * @param string $funcName The function name.
     * @return void
     */
    public static function UndefinedFunctionCalled($funcName) {}

    /**
     * new Error("Call to undefined function {}()")
     * @param string $typeName Class name.
     * @param string $funcName The function name.
     * @return void
     */
    public static function UndefinedMethodCalled($typeName, $funcName) {}

    /**
     * Reports an error when a variable should be PHP object but it is not.
     * @param \Pchp\Core\PhpValue $var The variable which was misused.
     * @param bool $reference Whether a reference modifier (=&) is used.
     * @return void
     */
    public static function VariableMisusedAsObject($var, $reference) {}

    /**
     * @param string $typename
     * @return void
     */
    public static function ObjectUsedAsArray($typename) {}

    /**
     * Recoverable fatal error: Object of class X could not be converted to string.
     * @param \System\Object $instance The object instance.
     * @return void
     */
    public static function ObjectToStringNotSupported($instance) {}

    /**
     * Recoverable fatal error: Object of class {0} could not be converted to {1}.
     * @param string $classname
     * @param string $targettype
     * @return void
     */
    public static function ObjectConvertError($classname, $targettype) {}

    /**
     * Converts exception message (ending by dot) to error message (not ending by a dot).
     * @param string $exceptionMessage The exception message.
     * @return string The error message.
     */
    public static function ToErrorMessage($exceptionMessage) {}

}
