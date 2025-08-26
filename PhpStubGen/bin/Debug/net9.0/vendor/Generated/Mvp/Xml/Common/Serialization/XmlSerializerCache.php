<?php
declare(strict_types=1);

namespace Mvp\Xml\Common\Serialization;

/**
 * Stub generated from .NET type Mvp.Xml.Common.Serialization.XmlSerializerCache
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class XmlSerializerCache implements \System\IDisposable
{
    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->NewSerializer->add(callable $callback);
     */
    public $NewSerializer;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->CacheHit->add(callable $callback);
     */
    public $CacheHit;

    /**
     * @method \System\Xml\Serialization\XmlSerializer GetSerializer(\System\Type $type, \System\Xml\Serialization\XmlRootAttribute $root)
     * @method \System\Xml\Serialization\XmlSerializer GetSerializer(\System\Type $type, \System\Xml\Serialization\XmlAttributeOverrides $overrides)
     * @method \System\Xml\Serialization\XmlSerializer GetSerializer(\System\Type $type, array $types)
     * @method \System\Xml\Serialization\XmlSerializer GetSerializer(\System\Type $type, \System\Xml\Serialization\XmlAttributeOverrides $overrides, array $types, \System\Xml\Serialization\XmlRootAttribute $root, string $defaultNamespace)
     */
    /**
     * @param \System\Type $type
     * @param string $defaultNamespace
     * @return \System\Xml\Serialization\XmlSerializer
     */
    public function GetSerializer($type, $defaultNamespace) {}

    /**
     * @return void
     */
    public function Dispose() {}

}
