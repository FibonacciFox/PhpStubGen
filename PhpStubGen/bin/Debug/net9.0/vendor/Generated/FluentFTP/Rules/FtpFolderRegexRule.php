<?php
declare(strict_types=1);

namespace FluentFTP\Rules;

/**
 * Stub generated from .NET type FluentFTP.Rules.FtpFolderRegexRule
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Only accept folders whose names match the given regular expression(s), or exclude folders that match.
 */
class FtpFolderRegexRule extends \FluentFTP\Rules\FtpRule
{
    /**
     * Checks if the FtpListItem Name does match any RegexPattern
     * @param \FluentFTP\FtpListItem $item
     * @return bool
     */
    public function IsAllowed($item) {}

}
