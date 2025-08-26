<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.Matrix
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A 3x3 matrix.
 */
class Matrix extends \System\ValueType
{
    /**
     * @var \Avalonia\Matrix
     * Returns the multiplicative identity matrix.
     */
    public static $Identity;

    /**
     * @var bool
     * Returns whether the matrix is the identity matrix.
     */
    public $IsIdentity;

    /**
     * @var bool
     * HasInverse Property - returns true if this matrix is invertible, false otherwise.
     */
    public $HasInverse;

    /**
     * @var float
     * The first element of the first row (scaleX).
     */
    public $M11;

    /**
     * @var float
     * The second element of the first row (skewY).
     */
    public $M12;

    /**
     * @var float
     * The third element of the first row (perspX: input x-axis perspective factor).
     */
    public $M13;

    /**
     * @var float
     * The first element of the second row (skewX).
     */
    public $M21;

    /**
     * @var float
     * The second element of the second row (scaleY).
     */
    public $M22;

    /**
     * @var float
     * The third element of the second row (perspY: input y-axis perspective factor).
     */
    public $M23;

    /**
     * @var float
     * The first element of the third row (offsetX/translateX).
     */
    public $M31;

    /**
     * @var float
     * The second element of the third row (offsetY/translateY).
     */
    public $M32;

    /**
     * @var float
     * The third element of the third row (perspZ: perspective scale factor).
     */
    public $M33;

    /**
     * @method \Avalonia\Matrix CreateRotation(float $radians, \Avalonia\Point $center)
     * @method \Avalonia\Matrix CreateScale(float $xScale, float $yScale)
     * @method \Avalonia\Matrix CreateTranslation(float $xPosition, float $yPosition)
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Creates a rotation matrix using the given rotation in radians.
     * @param float $radians The amount of rotation, in radians.
     * @return \Avalonia\Matrix A rotation matrix.
     */
    public static function CreateRotation($radians) {}

    /**
     * Creates a skew matrix from the given axis skew angles in radians.
     * @param float $xAngle The amount of skew along the X-axis, in radians.
     * @param float $yAngle The amount of skew along the Y-axis, in radians.
     * @return \Avalonia\Matrix A rotation matrix.
     */
    public static function CreateSkew($xAngle, $yAngle) {}

    /**
     * Creates a scale matrix from the given vector scale.
     * @param \Avalonia\Vector $scales The scale to use.
     * @return \Avalonia\Matrix A scaling matrix.
     */
    public static function CreateScale($scales) {}

    /**
     * Creates a translation matrix from the given vector.
     * @param \Avalonia\Vector $position The translation position.
     * @return \Avalonia\Matrix A translation matrix.
     */
    public static function CreateTranslation($position) {}

    /**
     * Converts an angle in degrees to radians.
     * @param float $angle The angle in degrees.
     * @return float The angle in radians.
     */
    public static function ToRadians($angle) {}

    /**
     * Appends another matrix as post-multiplication operation. Equivalent to this * value;
     * @param \Avalonia\Matrix $value A matrix.
     * @return \Avalonia\Matrix Post-multiplied matrix.
     */
    public function Append($value) {}

    /**
     * Prepends another matrix as pre-multiplication operation. Equivalent to value * this;
     * @param \Avalonia\Matrix $value A matrix.
     * @return \Avalonia\Matrix Pre-multiplied matrix.
     */
    public function Prepend($value) {}

    /**
     * Calculates the determinant for this matrix.
     * @return float The determinant.
     */
    public function GetDeterminant() {}

    /**
     * Transforms the point with the matrix
     * @param \Avalonia\Point $p The point to be transformed
     * @return \Avalonia\Point The transformed point
     */
    public function Transform($p) {}

    /**
     * Returns a boolean indicating whether the matrix is equal to the other given matrix.
     * @param \Avalonia\Matrix $other The other matrix to test equality against.
     * @return bool True if this matrix is equal to other; False otherwise.
     */
    public function Equals($other) {}

    /**
     * Returns the hash code for this instance.
     * @return int The hash code.
     */
    public function GetHashCode() {}

    /**
     * Determines if the current matrix contains perspective (non-affine) transforms (true) or only (affine) transforms that could be mapped into an 2x3 matrix (false).
     * @return bool
     */
    public function ContainsPerspective() {}

    /**
     * Returns a String representing this matrix instance.
     * @return string The string representation.
     */
    public function ToString() {}

    /**
     * Inverts the Matrix.
     * @return \Avalonia\Matrix The inverted matrix.
     */
    public function Invert() {}

    /**
     * Parses a  string.
     * @param string $s Six or nine comma-delimited double values (m11, m12, m21, m22, offsetX, offsetY[, perspX, perspY, perspZ]) that describe the new
     * @return \Avalonia\Matrix The .
     */
    public static function Parse($s) {}

}
