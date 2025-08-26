<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.MediaPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  describes a set of security permissions that controls the ability for audio, image, and video media to work in a partial-trust Windows Presentation Foundation (WPF) application.
 */
class MediaPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * @var \System\Security\Permissions\MediaPermissionAudio
     * Gets the current value of the audio permission level.
     */
    public $Audio;

    /**
     * @var \System\Security\Permissions\MediaPermissionVideo
     * Gets the current value of the video permission level.
     */
    public $Video;

    /**
     * @var \System\Security\Permissions\MediaPermissionImage
     * Gets the current value of the image permission level.
     */
    public $Image;

    /**
     * Returns a value indicating whether the current permission is unrestricted.
     * @return bool if the audio, image, and video permissions are all unrestricted; otherwise, .
     */
    public function IsUnrestricted() {}

    /**
     * Determines whether the current permission is a subset of the specified permission.
     * @param \System\Security\IPermission $target A permission that is to be tested for the subset relationship. This permission must be of the same type as the current permission.
     * @return bool if the current permission is a subset of the specified permission; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Creates and returns a permission that is the intersection of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to intersect with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission The intersection of two permissions is a permission that describes the state that they both describe in common. Only a demand that passes both original permissions will be valid for the intersected permission.
     */
    public function Intersect($target) {}

    /**
     * Creates a permission that is the union of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to combine with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the union of the current permission and the specified permission.
     */
    public function Union($target) {}

    /**
     * Creates and returns an identical copy of the current permission.
     * @return \System\Security\IPermission A copy of the current permission.
     */
    public function Copy() {}

    /**
     * Creates an XML encoding of the permission and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the permission, including any state information.
     */
    public function ToXml() {}

    /**
     * Reconstructs a permission with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $securityElement The XML encoding to use to reconstruct the permission.
     * @return void
     */
    public function FromXml($securityElement) {}

}
