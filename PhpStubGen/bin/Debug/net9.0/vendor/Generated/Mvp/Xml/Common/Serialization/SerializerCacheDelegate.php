<?php
declare(strict_types=1);

namespace Mvp\Xml\Common\Serialization;

/**
 * Stub generated from .NET type Mvp.Xml.Common.Serialization.SerializerCacheDelegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SerializerCacheDelegate extends \System\MulticastDelegate
{
    /**
     * @param \System\Type $type
     * @param \System\Xml\Serialization\XmlAttributeOverrides $overrides
     * @param array $types
     * @param \System\Xml\Serialization\XmlRootAttribute $root
     * @param string $defaultNamespace
     * @return void
     */
    public function Invoke($type, $overrides, $types, $root, $defaultNamespace) {}

    /**
     * @param \System\Type $type
     * @param \System\Xml\Serialization\XmlAttributeOverrides $overrides
     * @param array $types
     * @param \System\Xml\Serialization\XmlRootAttribute $root
     * @param string $defaultNamespace
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($type, $overrides, $types, $root, $defaultNamespace, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
