<?php
declare(strict_types=1);

namespace FluentFTP\Rules;

/**
 * Stub generated from .NET type FluentFTP.Rules.FtpFileExtensionRule
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Only accept files that have the given extension, or exclude files of a given extension.
 */
class FtpFileExtensionRule extends \FluentFTP\Rules\FtpRule
{
    /**
     * Checks if the files has the given extension, or exclude files of the given extension.
     * @param \FluentFTP\FtpListItem $item
     * @return bool
     */
    public function IsAllowed($item) {}

}
