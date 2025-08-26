<?php
declare(strict_types=1);

namespace MySqlConnector\Authentication;

/**
 * Stub generated from .NET type MySqlConnector.Authentication.AuthenticationPlugins
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A registry of known authentication plugins.
 */
abstract class AuthenticationPlugins
{
    /**
     * Registers the specified authentication plugin. The name of this plugin must be unique.
     * @param \MySqlConnector\Authentication\IAuthenticationPlugin $plugin The authentication plugin.
     * @return void
     */
    public static function Register($plugin) {}

}
