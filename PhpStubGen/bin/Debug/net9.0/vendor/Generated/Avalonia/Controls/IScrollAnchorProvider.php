<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.IScrollAnchorProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies a contract for a scrolling control that supports scroll anchoring.
 */
interface IScrollAnchorProvider
{
    /**
     * @property \Avalonia\Controls\Control $CurrentAnchor The currently chosen anchor element to use for scroll anchoring.
     */
    /**
     * Registers a control as a potential scroll anchor candidate.
     * @param \Avalonia\Controls\Control $element A control within the subtree of the .
     * @return void
     */
    public function RegisterAnchorCandidate($element);

    /**
     * Unregisters a control as a potential scroll anchor candidate.
     * @param \Avalonia\Controls\Control $element A control within the subtree of the .
     * @return void
     */
    public function UnregisterAnchorCandidate($element);

}
