<?php
declare(strict_types=1);

namespace FluentFTP\Helpers;

/**
 * Stub generated from .NET type FluentFTP.Helpers.FtpListParser
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Parses a line from a file listing using the first successful parser, or the specified parser. Returns an FtpListItem object representing the parsed line, or null if the line was unable to be parsed.
 */
class FtpListParser
{
    /**
     * Try to auto-detect which parser is suitable given a system string.
     * @param \FluentFTP\FtpOperatingSystem $system
     * @param \FluentFTP\FtpParser $forcedParser
     * @return void
     */
    public function Init($system, $forcedParser = null) {}

}
