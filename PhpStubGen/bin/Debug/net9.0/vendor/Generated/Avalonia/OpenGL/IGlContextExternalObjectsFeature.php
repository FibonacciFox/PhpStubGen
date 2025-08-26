<?php
declare(strict_types=1);

namespace Avalonia\OpenGL;

/**
 * Stub generated from .NET type Avalonia.OpenGL.IGlContextExternalObjectsFeature
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IGlContextExternalObjectsFeature
{
    /**
     * @property array $DeviceLuid
     * @property array $DeviceUuid
     */
    /**
     * @param string $type
     * @param \Avalonia\PixelSize $size
     * @param \Avalonia\Platform\PlatformGraphicsExternalImageFormat $format
     * @return \Avalonia\OpenGL\IGlExportableExternalImageTexture
     */
    public function CreateImage($type, $size, $format);

    /**
     * @param string $type
     * @return \Avalonia\OpenGL\IGlExportableExternalImageTexture
     */
    public function CreateSemaphore($type);

    /**
     * @param \Avalonia\Platform\IPlatformHandle $handle
     * @param \Avalonia\Platform\PlatformGraphicsExternalImageProperties $properties
     * @return \Avalonia\OpenGL\IGlExternalImageTexture
     */
    public function ImportImage($handle, $properties);

    /**
     * @param \Avalonia\Platform\IPlatformHandle $handle
     * @return \Avalonia\OpenGL\IGlExternalSemaphore
     */
    public function ImportSemaphore($handle);

    /**
     * @param string $imageHandleType
     * @return \Avalonia\Rendering\Composition\CompositionGpuImportedImageSynchronizationCapabilities
     */
    public function GetSynchronizationCapabilities($imageHandleType);

}
