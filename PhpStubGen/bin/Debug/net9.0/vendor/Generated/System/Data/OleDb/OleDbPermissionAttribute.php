<?php
declare(strict_types=1);

namespace System\Data\OleDb;

/**
 * Stub generated from .NET type System.Data.OleDb.OleDbPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Associates a security action with a custom security attribute.
 */
class OleDbPermissionAttribute extends \System\Data\Common\DBDataPermissionAttribute
{
    /**
     * @var string
     * Gets or sets a comma-delimited string that contains a list of supported providers.
     */
    public $Provider;

    /**
     * Returns an  object that is configured according to the attribute properties.
     * @return \System\Security\IPermission An  object.
     */
    public function CreatePermission() {}

}
