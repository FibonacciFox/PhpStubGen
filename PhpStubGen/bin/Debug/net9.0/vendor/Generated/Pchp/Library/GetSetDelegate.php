<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.StandardPhpOptions.GetSetDelegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class GetSetDelegate extends \System\MulticastDelegate
{
    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\IPhpConfigurationService $config
     * @param string $option
     * @param \Pchp\Core\PhpValue $value
     * @param \Pchp\Library\StandardPhpOptions\IniAction $action
     * @return \Pchp\Core\PhpValue
     */
    public function Invoke($ctx, $config, $option, $value, $action) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\IPhpConfigurationService $config
     * @param string $option
     * @param \Pchp\Core\PhpValue $value
     * @param \Pchp\Library\StandardPhpOptions\IniAction $action
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($ctx, $config, $option, $value, $action, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return \Pchp\Core\PhpValue
     */
    public function EndInvoke($result) {}

}
