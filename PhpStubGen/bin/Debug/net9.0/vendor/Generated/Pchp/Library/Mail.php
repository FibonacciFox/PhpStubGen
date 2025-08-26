<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Mail
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Mail
{
    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $to
     * @param string $subject
     * @param string $message
     * @param string $additional_headers
     * @param string $additional_parameters
     * @return bool
     */
    public static function mail($ctx, $to, $subject, $message, $additional_headers = null, $additional_parameters = null) {}

    /**
     * Counts hash value needed by EZMLM.
     * @param string $addr Mail address for which is hash value calculating.
     * @return int Calculated hash value.
     */
    public static function ezmlm_hash($addr) {}

}
