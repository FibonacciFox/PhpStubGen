<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.PathGeometry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PathGeometry extends \Avalonia\Media\StreamGeometry
{
    /**
     * @var \Avalonia\Media\PathFigures
     * Gets or sets the figures.
     */
    public $Figures;

    /**
     * @var \Avalonia\Media\FillRule
     * Gets or sets the fill rule.
     */
    public $FillRule;

    /**
     * Parses the specified path data to a .
     * @param string $pathData The s.
     * @return \Avalonia\Media\PathGeometry
     */
    public static function Parse($pathData) {}

    /**
     * @return string
     */
    public function ToString() {}

}
