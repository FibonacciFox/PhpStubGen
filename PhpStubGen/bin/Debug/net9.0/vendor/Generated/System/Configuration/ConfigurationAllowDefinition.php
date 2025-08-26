<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigurationAllowDefinition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the locations within the configuration-file hierarchy that can set or override the properties contained within a  object.
 */
class ConfigurationAllowDefinition
{
    public const int MachineOnly = 0;
    public const int MachineToWebRoot = 100;
    public const int MachineToApplication = 200;
    public const int Everywhere = 300;
}
