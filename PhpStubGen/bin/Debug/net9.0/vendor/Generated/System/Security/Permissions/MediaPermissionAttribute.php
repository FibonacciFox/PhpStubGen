<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.MediaPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security.
 */
class MediaPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var \System\Security\Permissions\MediaPermissionAudio
     * Gets or sets the audio permission level for the .
     */
    public $Audio;

    /**
     * @var \System\Security\Permissions\MediaPermissionVideo
     * Gets or sets the video permission level for the .
     */
    public $Video;

    /**
     * @var \System\Security\Permissions\MediaPermissionImage
     * Gets or sets the image permission level for the .
     */
    public $Image;

    /**
     * Creates and returns a new .
     * @return \System\Security\IPermission A  that corresponds to this attribute.
     */
    public function CreatePermission() {}

}
