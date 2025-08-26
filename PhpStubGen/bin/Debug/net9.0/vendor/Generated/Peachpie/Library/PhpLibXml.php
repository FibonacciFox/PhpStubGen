<?php
declare(strict_types=1);

namespace Peachpie\Library;

/**
 * Stub generated from .NET type Peachpie.Library.PhpLibXml
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PhpLibXml
{
    /**
     * @method bool libxml_disable_entity_loader(\Pchp\Core\Context $ctx, bool $disable)
     */
    /**
     * Reports a  containing given information using internal error handler or forwards the error to common error handler.
     * @param \Pchp\Core\Context $ctx
     * @param int $level
     * @param int $code
     * @param int $line
     * @param int $column
     * @param string $message
     * @param string $file
     * @return void
     */
    public static function IssueXmlError($ctx, $level, $code, $line, $column, $message, $file) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public static function libxml_clear_errors($ctx) {}

    /**
     * @param bool $disable
     * @return bool
     */
    public static function libxml_disable_entity_loader($disable = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray
     */
    public static function libxml_get_errors($ctx) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return \Peachpie\Library\LibXMLError
     */
    public static function libxml_get_last_error($ctx) {}

    /**
     * @param \Pchp\Core\PhpResource $streams_context
     * @return void
     */
    public static function libxml_set_streams_context($streams_context) {}

    /**
     * Disable libxml errors and allow user to fetch error information as needed.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param bool $use_errors Enable (TRUE) user error handling or disable (FALSE) user error handling. Disabling will also clear any existing libxml errors.
     * @return bool This function returns the previous value of .
     */
    public static function libxml_use_internal_errors($ctx, $use_errors = null) {}

}
