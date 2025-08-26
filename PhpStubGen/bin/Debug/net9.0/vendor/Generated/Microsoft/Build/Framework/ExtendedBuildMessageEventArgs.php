<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.ExtendedBuildMessageEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Generic custom build events including extended data for event enriching. Extended data are implemented by
 */
class ExtendedBuildMessageEventArgs extends \Microsoft\Build\Framework\BuildMessageEventArgs implements \Microsoft\Build\Framework\IExtendedBuildEventArgs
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
