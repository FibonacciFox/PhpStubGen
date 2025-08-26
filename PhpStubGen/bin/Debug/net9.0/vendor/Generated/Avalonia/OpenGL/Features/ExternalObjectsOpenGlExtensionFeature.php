<?php
declare(strict_types=1);

namespace Avalonia\OpenGL\Features;

/**
 * Stub generated from .NET type Avalonia.OpenGL.Features.ExternalObjectsOpenGlExtensionFeature
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ExternalObjectsOpenGlExtensionFeature implements \Avalonia\OpenGL\IGlContextExternalObjectsFeature
{
    /**
     * @var array
     */
    public $DeviceLuid;

    /**
     * @var array
     */
    public $DeviceUuid;

    /**
     * @param \Avalonia\OpenGL\IGlContext $context
     * @return \Avalonia\OpenGL\Features\ExternalObjectsOpenGlExtensionFeature
     */
    public static function TryCreate($context) {}

    /**
     * @param string $type
     * @param \Avalonia\PixelSize $size
     * @param \Avalonia\Platform\PlatformGraphicsExternalImageFormat $format
     * @return \Avalonia\OpenGL\IGlExportableExternalImageTexture
     */
    public function CreateImage($type, $size, $format) {}

    /**
     * @param string $type
     * @return \Avalonia\OpenGL\IGlExportableExternalImageTexture
     */
    public function CreateSemaphore($type) {}

    /**
     * @param \Avalonia\Platform\IPlatformHandle $handle
     * @param \Avalonia\Platform\PlatformGraphicsExternalImageProperties $properties
     * @return \Avalonia\OpenGL\IGlExternalImageTexture
     */
    public function ImportImage($handle, $properties) {}

    /**
     * @param \Avalonia\Platform\IPlatformHandle $handle
     * @return \Avalonia\OpenGL\IGlExternalSemaphore
     */
    public function ImportSemaphore($handle) {}

    /**
     * @param string $imageHandleType
     * @return \Avalonia\Rendering\Composition\CompositionGpuImportedImageSynchronizationCapabilities
     */
    public function GetSynchronizationCapabilities($imageHandleType) {}

    /**
     * @return array
     */
    public function get_DeviceLuid() {}

    /**
     * @return array
     */
    public function get_DeviceUuid() {}

}
