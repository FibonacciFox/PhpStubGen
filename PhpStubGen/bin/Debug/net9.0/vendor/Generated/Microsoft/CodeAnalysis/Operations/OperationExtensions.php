<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.OperationExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class OperationExtensions
{
    /**
     * @method string GetArgumentName(\Microsoft\CodeAnalysis\Operations\IDynamicIndexerAccessOperation $dynamicOperation, int $index)
     * @method string GetArgumentName(\Microsoft\CodeAnalysis\Operations\IDynamicObjectCreationOperation $dynamicOperation, int $index)
     */
    /**
     * Gets the variable initializer for the given , checking to see if there is a parent initializer if the single variable initializer is null.
     * @param \Microsoft\CodeAnalysis\Operations\IVariableDeclaratorOperation $declarationOperation Single variable declaration to retrieve initializer for.
     * @return \Microsoft\CodeAnalysis\Operations\IVariableInitializerOperation
     */
    public static function GetVariableInitializer($declarationOperation) {}

    /**
     * Get an optional argument name for a named argument to the given  at the given .
     * @param \Microsoft\CodeAnalysis\Operations\IDynamicInvocationOperation $dynamicOperation Dynamic or late bound operation.
     * @param int $index Argument index.
     * @return string
     */
    public static function GetArgumentName($dynamicOperation, $index) {}

    /**
     * Gets either a loop or a switch operation that corresponds to the given branch operation.
     * @param \Microsoft\CodeAnalysis\Operations\IBranchOperation $operation The branch operation for which a corresponding operation is looked up
     * @return \Microsoft\CodeAnalysis\IOperation The corresponding operation or null in case not found (e.g. no loop or switch syntax, or the branch is not a break or continue)
     */
    public static function GetCorrespondingOperation($operation) {}

}
