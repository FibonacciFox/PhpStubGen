<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.UniformGrid
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A  with uniform column and row sizes.
 */
class UniformGrid extends \Avalonia\Controls\Panel
{
    /**
     * @var int
     * Specifies the row count. If set to 0, row count will be calculated automatically.
     */
    public $Rows;

    /**
     * @var int
     * Specifies the column count. If set to 0, column count will be calculated automatically.
     */
    public $Columns;

    /**
     * @var int
     * Specifies, for the first row, the column where the items should start.
     */
    public $FirstColumn;

    /**
     * @var float
     * Specifies the spacing between rows.
     */
    public $RowSpacing;

    /**
     * @var float
     * Specifies the spacing between columns.
     */
    public $ColumnSpacing;

}
