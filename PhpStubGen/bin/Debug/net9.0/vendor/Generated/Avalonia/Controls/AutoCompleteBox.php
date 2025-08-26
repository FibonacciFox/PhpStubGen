<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.AutoCompleteBox
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a control that provides a text box for user input and a drop-down that contains possible matches based on the input in the text box.
 */
class AutoCompleteBox extends \Avalonia\Controls\Primitives\TemplatedControl
{
    /**
     * @var int
     * Gets or sets the caret index
     */
    public $CaretIndex;

    /**
     * @var int
     * Gets or sets the minimum number of characters required to be entered in the text box before the  displays possible matches.
     */
    public $MinimumPrefixLength;

    /**
     * @var bool
     * Gets or sets a value indicating whether the first possible match found during the filtering process will be displayed automatically in the text box.
     */
    public $IsTextCompletionEnabled;

    /**
     * @var \Avalonia\Controls\Templates\IDataTemplate
     * Gets or sets the  used to display each item in the drop-down portion of the control.
     */
    public $ItemTemplate;

    /**
     * @var \System\TimeSpan
     * Gets or sets the minimum delay, after text is typed in the text box before the control populates the list of possible matches in the drop-down.
     */
    public $MinimumPopulateDelay;

    /**
     * @var float
     * Gets or sets the maximum height of the drop-down portion of the control.
     */
    public $MaxDropDownHeight;

    /**
     * @var bool
     * Gets or sets a value indicating whether the drop-down portion of the control is open.
     */
    public $IsDropDownOpen;

    /**
     * @var bool
     * Gets or sets a value that determines whether the  clears its selection after it loses focus.
     */
    public $ClearSelectionOnLostFocus;

    /**
     * @var \Avalonia\Data\IBinding
     * Gets or sets the   that is used to get the values for display in the text portion of the control.
     */
    public $ValueMemberBinding;

    /**
     * @var \System\Object
     * Gets or sets the selected item in the drop-down.
     */
    public $SelectedItem;

    /**
     * @var string
     * Gets or sets the text in the text box portion of the control.
     */
    public $Text;

    /**
     * @var string
     * Gets the text that is used to filter items in the item collection.
     */
    public $SearchText;

    /**
     * @var \Avalonia\Controls\AutoCompleteFilterMode
     * Gets or sets how the text in the text box is used to filter items specified by the property for display in the drop-down.
     */
    public $FilterMode;

    /**
     * @var string
     */
    public $Watermark;

    /**
     * @var \System\Collections\IEnumerable
     * Gets or sets a collection that is used to generate the items for the drop-down portion of the  control.
     */
    public $ItemsSource;

    /**
     * @var int
     * Gets or sets the maximum number of characters that the  can accept. This constraint only applies for manually entered (user-inputted) text.
     */
    public $MaxLength;

    /**
     * @var \System\Object
     * Gets or sets custom content that is positioned on the left side of the text layout box
     */
    public $InnerLeftContent;

    /**
     * @var \System\Object
     * Gets or sets custom content that is positioned on the right side of the text layout box
     */
    public $InnerRightContent;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs asynchronously when the text in the  portion of the changes.
     * Use: $hook = $this->TextChanged->add(callable $callback);
     */
    public $TextChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the is populating the drop-down with possible matches based on the  property.
     * Use: $hook = $this->Populating->add(callable $callback);
     */
    public $Populating;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the has populated the drop-down with possible matches based on the  property.
     * Use: $hook = $this->Populated->add(callable $callback);
     */
    public $Populated;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the value of the  property is changing from false to true.
     * Use: $hook = $this->DropDownOpening->add(callable $callback);
     */
    public $DropDownOpening;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the value of the  property has changed from false to true and the drop-down is open.
     * Use: $hook = $this->DropDownOpened->add(callable $callback);
     */
    public $DropDownOpened;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the  property is changing from true to false.
     * Use: $hook = $this->DropDownClosing->add(callable $callback);
     */
    public $DropDownClosing;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the  property was changed from true to false and the drop-down is open.
     * Use: $hook = $this->DropDownClosed->add(callable $callback);
     */
    public $DropDownClosed;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the selected item in the drop-down portion of the has changed.
     * Use: $hook = $this->SelectionChanged->add(callable $callback);
     */
    public $SelectionChanged;

    /**
     * Notifies the that the  property has been set and the data can be filtered to provide possible matches in the drop-down.
     * @return void
     */
    public function PopulateComplete() {}

}
