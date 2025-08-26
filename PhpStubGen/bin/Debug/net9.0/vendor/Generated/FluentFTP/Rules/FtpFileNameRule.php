<?php
declare(strict_types=1);

namespace FluentFTP\Rules;

/**
 * Stub generated from .NET type FluentFTP.Rules.FtpFileNameRule
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Only accept files that have the given name, or exclude files of a given name.
 */
class FtpFileNameRule extends \FluentFTP\Rules\FtpRule
{
    /**
     * Checks if the files has the given name, or exclude files of the given name.
     * @param \FluentFTP\FtpListItem $item
     * @return bool
     */
    public function IsAllowed($item) {}

}
