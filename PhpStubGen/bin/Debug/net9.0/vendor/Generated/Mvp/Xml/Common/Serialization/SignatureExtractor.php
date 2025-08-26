<?php
declare(strict_types=1);

namespace Mvp\Xml\Common\Serialization;

/**
 * Stub generated from .NET type Mvp.Xml.Common.Serialization.SignatureExtractor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class SignatureExtractor
{
    /**
     * @param string $defaultNamespace
     * @return string
     */
    public static function GetDefaultNamespaceSignature($defaultNamespace) {}

    /**
     * @param \System\Xml\Serialization\XmlRootAttribute $root
     * @return string
     */
    public static function GetXmlRootSignature($root) {}

    /**
     * @param \System\Xml\Serialization\XmlAttributeOverrides $overrides
     * @return string
     */
    public static function GetOverridesSignature($overrides) {}

    /**
     * @param array $types
     * @return string
     */
    public static function GetTypeArraySignature($types) {}

}
