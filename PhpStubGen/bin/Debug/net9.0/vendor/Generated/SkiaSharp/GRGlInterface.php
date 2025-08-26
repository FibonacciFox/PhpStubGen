<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.GRGlInterface
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  is used to interface with OpenGL.
 */
class GRGlInterface extends \SkiaSharp\SKObject implements \SkiaSharp\ISKReferenceCounted, \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @method \SkiaSharp\GRGlInterface Create(\SkiaSharp\GRGlGetProcedureAddressDelegate $get)
     * @method \SkiaSharp\GRGlInterface CreateAngle(\SkiaSharp\GRGlGetProcedureAddressDelegate $get)
     * @method \SkiaSharp\GRGlInterface AssembleInterface(\System\Object $context, \SkiaSharp\GRGlGetProcDelegate $get)
     * @method \SkiaSharp\GRGlInterface AssembleAngleInterface(\System\Object $context, \SkiaSharp\GRGlGetProcDelegate $get)
     * @method \SkiaSharp\GRGlInterface AssembleGlInterface(\System\Object $context, \SkiaSharp\GRGlGetProcDelegate $get)
     * @method \SkiaSharp\GRGlInterface AssembleGlesInterface(\System\Object $context, \SkiaSharp\GRGlGetProcDelegate $get)
     */
    /**
     * To be added.
     * @return \SkiaSharp\GRGlInterface To be added.
     */
    public static function Create() {}

    /**
     * To be added.
     * @return \SkiaSharp\GRGlInterface To be added.
     */
    public static function CreateAngle() {}

    /**
     * To be added.
     * @param \SkiaSharp\GRGlGetProcedureAddressDelegate $get To be added.
     * @return \SkiaSharp\GRGlInterface To be added.
     */
    public static function CreateOpenGl($get) {}

    /**
     * To be added.
     * @param \SkiaSharp\GRGlGetProcedureAddressDelegate $get To be added.
     * @return \SkiaSharp\GRGlInterface To be added.
     */
    public static function CreateGles($get) {}

    /**
     * To be added.
     * @param \SkiaSharp\GRGlGetProcedureAddressDelegate $get To be added.
     * @return \SkiaSharp\GRGlInterface To be added.
     */
    public static function CreateWebGl($get) {}

    /**
     * To be added.
     * @param \System\IntPtr $evas To be added.
     * @return \SkiaSharp\GRGlInterface To be added.
     */
    public static function CreateEvas($evas) {}

    /**
     * Create a  using the platform-default OpenGL implementation.
     * @return \SkiaSharp\GRGlInterface Returns the new , or  if one could not be created.
     */
    public static function CreateDefaultInterface() {}

    /**
     * Create a  using the platform OpenGL implementation.
     * @return \SkiaSharp\GRGlInterface Returns the new , or  if one could not be created.
     */
    public static function CreateNativeGlInterface() {}

    /**
     * Create a  using the ANGLE OpenGL implementation.
     * @return \SkiaSharp\GRGlInterface Returns the new , or  if one could not be created.
     */
    public static function CreateNativeAngleInterface() {}

    /**
     * Create a  using the Evas OpenGL implementation.
     * @param \System\IntPtr $evas The pointer to the Evas_GL object to use.
     * @return \SkiaSharp\GRGlInterface Returns the new , or  if one could not be created.
     */
    public static function CreateNativeEvasInterface($evas) {}

    /**
     * Assemble an platform-specific  using the specified delegate.
     * @param \SkiaSharp\GRGlGetProcDelegate $get The delegate used to locate entry points.
     * @return \SkiaSharp\GRGlInterface Returns the new , or  if one could not be created.
     */
    public static function AssembleInterface($get) {}

    /**
     * Assemble an ANGLE  using the specified delegate.
     * @param \SkiaSharp\GRGlGetProcDelegate $get The delegate used to locate entry points.
     * @return \SkiaSharp\GRGlInterface Returns the new , or  if one could not be created.
     */
    public static function AssembleAngleInterface($get) {}

    /**
     * Assemble an OpenGL  using the specified delegate.
     * @param \SkiaSharp\GRGlGetProcDelegate $get The delegate used to locate entry points.
     * @return \SkiaSharp\GRGlInterface Returns the new , or  if one could not be created.
     */
    public static function AssembleGlInterface($get) {}

    /**
     * Assemble an OpenGL ES  using the specified delegate.
     * @param \SkiaSharp\GRGlGetProcDelegate $get The delegate used to locate entry points.
     * @return \SkiaSharp\GRGlInterface Returns the new , or  if one could not be created.
     */
    public static function AssembleGlesInterface($get) {}

    /**
     * Validates that the  supports its advertised standard.
     * @return bool Returns true if all the entry points are specified, and any required extensions exist.
     */
    public function Validate() {}

    /**
     * Checks to see if the underlying OpenGL backend has the specified extension.
     * @param string $extension The extension to check for.
     * @return bool Returns true if the backend has the extension, otherwise false.
     */
    public function HasExtension($extension) {}

    /**
     * @return \System\IntPtr
     */
    public function get_Handle() {}

}
