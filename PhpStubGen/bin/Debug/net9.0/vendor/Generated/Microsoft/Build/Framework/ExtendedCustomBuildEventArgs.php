<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.ExtendedCustomBuildEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Generic custom event. Extended data are implemented by
 */
class ExtendedCustomBuildEventArgs extends \Microsoft\Build\Framework\CustomBuildEventArgs implements \Microsoft\Build\Framework\IExtendedBuildEventArgs
{
    /**
     * @var string
     */
    public $ExtendedType;

    /**
     * @var string
     */
    public $ExtendedData;

    /**
     * @return string
     */
    public function get_ExtendedType() {}

    /**
     * @param string $value
     * @return void
     */
    public function set_ExtendedType($value) {}

    /**
     * @return string
     */
    public function get_ExtendedData() {}

    /**
     * @param string $value
     * @return void
     */
    public function set_ExtendedData($value) {}

}
