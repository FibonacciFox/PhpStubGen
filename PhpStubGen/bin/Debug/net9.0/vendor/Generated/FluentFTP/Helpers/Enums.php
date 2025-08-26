<?php
declare(strict_types=1);

namespace FluentFTP\Helpers;

/**
 * Stub generated from .NET type FluentFTP.Helpers.Enums
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods related to FTP tasks
 */
abstract class Enums
{
    /**
     * Validates that the FtpError flags set are not in an invalid combination.
     * @param \FluentFTP\FtpError $options The error handling options set
     * @return bool True if a valid combination, otherwise false
     */
    public static function IsValidCombination($options) {}

    /**
     * Checks if the operation was successful or skipped (indicating success).
     * @param \FluentFTP\FtpStatus $status
     * @return bool
     */
    public static function IsSuccess($status) {}

    /**
     * Checks if the operation has failed.
     * @param \FluentFTP\FtpStatus $status
     * @return bool
     */
    public static function IsFailure($status) {}

}
