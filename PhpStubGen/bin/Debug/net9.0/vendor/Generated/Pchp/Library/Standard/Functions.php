<?php
declare(strict_types=1);

namespace Pchp\Library\Standard;

/**
 * Stub generated from .NET type Pchp.Library.Standard.Functions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Functions
{
    /**
     * Calls a function or a method defined by callback with given arguments.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\IPhpCallable $function Target callback.
     * @param array $args The arguments.
     * @return \Pchp\Core\PhpValue The return value.
     */
    public static function call_user_func($ctx, $function, $args) {}

    /**
     * Calls a function or a method defined by callback with arguments stored in an array.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\IPhpCallable $function Target callback.
     * @param \Pchp\Core\PhpArray $args Arguments. Can be null.
     * @return \Pchp\Core\PhpValue The returned value.
     */
    public static function call_user_func_array($ctx, $function, $args) {}

    /**
     * Calls a user defined function or method given by the function parameter, with the following arguments. This function must be called within a method context, it can't be used outside a class. It uses the late static binding.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\Reflection\PhpTypeInfo $static
     * @param \Pchp\Core\IPhpCallable $function
     * @param array $args
     * @return \Pchp\Core\PhpValue
     */
    public static function forward_static_call($ctx, $static, $function, $args) {}

    /**
     * Calls a user defined function or method given by the function parameter. This function must be called within a method context, it can't be used outside a class. It uses the late static binding. All arguments of the forwarded method are passed as values, and as an array, similarly to .
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\Reflection\PhpTypeInfo $static
     * @param \Pchp\Core\IPhpCallable $function
     * @param \Pchp\Core\PhpArray $args
     * @return \Pchp\Core\PhpValue
     */
    public static function forward_static_call_array($ctx, $static, $function, $args) {}

    /**
     * Registers callback which will be called when script processing is complete but before the request has been complete. Function has no return value.
     * @param \Pchp\Core\Context $ctx Runtime context. Cannot be null.
     * @param \Pchp\Core\IPhpCallable $function The function which is called after main code of the script is finishes execution.
     * @param array $arguments Parameters for the .
     * @return void
     */
    public static function register_shutdown_function($ctx, $function, $arguments) {}

}
