<?php
declare(strict_types=1);

namespace FluentFTP\Rules;

/**
 * Stub generated from .NET type FluentFTP.Rules.FtpSizeRule
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Only accept files that are of the given size, or within the given range of sizes.
 */
class FtpSizeRule extends \FluentFTP\Rules\FtpRule
{
    /**
     * Checks if the file is of the given size, or within the given range of sizes.
     * @param \FluentFTP\FtpListItem $result
     * @return bool
     */
    public function IsAllowed($result) {}

}
