<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigurationAllowExeDefinition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the locations within the configuration-file hierarchy that can set or override the properties contained within a  object.
 */
class ConfigurationAllowExeDefinition
{
    public const int MachineOnly = 0;
    public const int MachineToApplication = 100;
    public const int MachineToRoamingUser = 200;
    public const int MachineToLocalUser = 300;
}
