<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.IBuildEngine8
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This interface extends  to let tasks know if a warning they are about to log will be converted into an error.
 */
interface IBuildEngine8 extends \Microsoft\Build\Framework\IBuildEngine7
{
    /**
     * Determines whether the logging service will convert the specified warning code into an error.
     * @param string $warningCode The warning code to check.
     * @return bool A boolean to determine whether the warning should be treated as an error.
     */
    public function ShouldTreatWarningAsError($warningCode);

}
