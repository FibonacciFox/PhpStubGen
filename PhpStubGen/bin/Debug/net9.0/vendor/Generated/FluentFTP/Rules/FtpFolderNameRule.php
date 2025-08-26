<?php
declare(strict_types=1);

namespace FluentFTP\Rules;

/**
 * Stub generated from .NET type FluentFTP.Rules.FtpFolderNameRule
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Only accept folders that have the given name, or exclude folders of a given name.
 */
class FtpFolderNameRule extends \FluentFTP\Rules\FtpRule
{
    /**
     * Checks if the folders has the given name, or exclude folders of the given name.
     * @param \FluentFTP\FtpListItem $item
     * @return bool
     */
    public function IsAllowed($item) {}

}
