<?php
declare(strict_types=1);

namespace System;

/**
 * Stub generated from .NET type System.ApplicationIdentity
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides the ability to uniquely identify a manifest-activated application. This class cannot be inherited.
 */
class ApplicationIdentity implements \System\Runtime\Serialization\ISerializable
{
    /**
     * @var string
     * Gets the full name of the application.
     */
    public $FullName;

    /**
     * @var string
     * Gets the location of the deployment manifest as a URL.
     */
    public $CodeBase;

    /**
     * Returns the full name of the manifest-activated application.
     * @return string The full name of the manifest-activated application.
     */
    public function ToString() {}

    /**
     * @param \System\Runtime\Serialization\SerializationInfo $info
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @return void
     */
    public function GetObjectData($info, $context) {}

}
