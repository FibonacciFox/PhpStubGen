<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Metadata\Profiles\Icc;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Metadata.Profiles.Icc.IccProfileHeader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains all values of an ICC profile header.
 */
class IccProfileHeader
{
    /**
     * @var int
     * Gets or sets the profile size in bytes (will be ignored when writing a profile).
     */
    public $Size;

    /**
     * @var string
     * Gets or sets the preferred CMM (Color Management Module) type.
     */
    public $CmmType;

    /**
     * @var \SixLabors\ImageSharp\Metadata\Profiles\Icc\IccVersion
     * Gets or sets the profiles version number.
     */
    public $Version;

    /**
     * @var \SixLabors\ImageSharp\Metadata\Profiles\Icc\IccProfileClass
     * Gets or sets the type of the profile.
     */
    public $Class;

    /**
     * @var \SixLabors\ImageSharp\Metadata\Profiles\Icc\IccColorSpaceType
     * Gets or sets the data colorspace.
     */
    public $DataColorSpace;

    /**
     * @var \SixLabors\ImageSharp\Metadata\Profiles\Icc\IccColorSpaceType
     * Gets or sets the profile connection space.
     */
    public $ProfileConnectionSpace;

    /**
     * @var \System\DateTime
     * Gets or sets the date and time this profile was created.
     */
    public $CreationDate;

    /**
     * @var string
     * Gets or sets the file signature. Should always be "acsp". Value will be ignored when writing a profile.
     */
    public $FileSignature;

    /**
     * @var \SixLabors\ImageSharp\Metadata\Profiles\Icc\IccPrimaryPlatformType
     * Gets or sets the primary platform this profile as created for
     */
    public $PrimaryPlatformSignature;

    /**
     * @var \SixLabors\ImageSharp\Metadata\Profiles\Icc\IccProfileFlag
     * Gets or sets the profile flags to indicate various options for the CMM such as distributed processing and caching options.
     */
    public $Flags;

    /**
     * @var int
     * Gets or sets the device manufacturer of the device for which this profile is created.
     */
    public $DeviceManufacturer;

    /**
     * @var int
     * Gets or sets the model of the device for which this profile is created.
     */
    public $DeviceModel;

    /**
     * @var \SixLabors\ImageSharp\Metadata\Profiles\Icc\IccDeviceAttribute
     * Gets or sets the device attributes unique to the particular device setup such as media type.
     */
    public $DeviceAttributes;

    /**
     * @var \SixLabors\ImageSharp\Metadata\Profiles\Icc\IccRenderingIntent
     * Gets or sets the rendering Intent.
     */
    public $RenderingIntent;

    /**
     * @var \System\Numerics\Vector3
     * Gets or sets The normalized XYZ values of the illuminant of the PCS.
     */
    public $PcsIlluminant;

    /**
     * @var string
     * Gets or sets profile creator signature.
     */
    public $CreatorSignature;

    /**
     * @var \SixLabors\ImageSharp\Metadata\Profiles\Icc\IccProfileId
     * Gets or sets the profile ID (hash).
     */
    public $Id;

}
