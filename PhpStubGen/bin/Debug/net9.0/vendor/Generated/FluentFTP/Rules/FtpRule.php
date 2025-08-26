<?php
declare(strict_types=1);

namespace FluentFTP\Rules;

/**
 * Stub generated from .NET type FluentFTP.Rules.FtpRule
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class used for all FTP Rules. Extend this class to create custom rules. You only need to provide an implementation for IsAllowed, and add any custom arguments that you require.
 */
class FtpRule
{
    /**
     * Returns true if the object has passed this rules.
     * @param \FluentFTP\FtpListItem $result
     * @return bool
     */
    public function IsAllowed($result) {}

}
