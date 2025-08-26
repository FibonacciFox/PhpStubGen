<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SymbolDisplayFormat
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes the formatting rules that should be used when displaying symbols.
 */
class SymbolDisplayFormat
{
    /**
     * @var \Microsoft\CodeAnalysis\SymbolDisplayFormat
     * Formats a symbol description as in a C# compiler error message.
     */
    public static $CSharpErrorMessageFormat;

    /**
     * @var \Microsoft\CodeAnalysis\SymbolDisplayFormat
     * Formats a symbol description as in a C# compiler short error message.
     */
    public static $CSharpShortErrorMessageFormat;

    /**
     * @var \Microsoft\CodeAnalysis\SymbolDisplayFormat
     * Formats a symbol description as in a Visual Basic compiler error message.
     */
    public static $VisualBasicErrorMessageFormat;

    /**
     * @var \Microsoft\CodeAnalysis\SymbolDisplayFormat
     * Formats a symbol description as in a Visual Basic compiler short error message.
     */
    public static $VisualBasicShortErrorMessageFormat;

    /**
     * @var \Microsoft\CodeAnalysis\SymbolDisplayFormat
     * Formats the names of all types and namespaces in a fully qualified style (including the global alias).
     */
    public static $FullyQualifiedFormat;

    /**
     * @var \Microsoft\CodeAnalysis\SymbolDisplayFormat
     * Formats a symbol description in a form that suits .
     */
    public static $MinimallyQualifiedFormat;

    /**
     * @var \Microsoft\CodeAnalysis\SymbolDisplayGlobalNamespaceStyle
     * Determines how the global namespace is displayed.
     */
    public $GlobalNamespaceStyle;

    /**
     * @var \Microsoft\CodeAnalysis\SymbolDisplayTypeQualificationStyle
     * Determines how types are qualified (e.g. Nested vs Containing.Nested vs Namespace.Containing.Nested).
     */
    public $TypeQualificationStyle;

    /**
     * @var \Microsoft\CodeAnalysis\SymbolDisplayGenericsOptions
     * Determines how generics (on types and methods) should be described (i.e. the level of detail).
     */
    public $GenericsOptions;

    /**
     * @var \Microsoft\CodeAnalysis\SymbolDisplayMemberOptions
     * Determines how fields, properties, events, and methods are displayed.
     */
    public $MemberOptions;

    /**
     * @var \Microsoft\CodeAnalysis\SymbolDisplayParameterOptions
     * Determines how parameters (of methods, properties/indexers, and delegates) are displayed.
     */
    public $ParameterOptions;

    /**
     * @var \Microsoft\CodeAnalysis\SymbolDisplayDelegateStyle
     * Determines how delegates are displayed (e.g. name vs full signature).
     */
    public $DelegateStyle;

    /**
     * @var \Microsoft\CodeAnalysis\SymbolDisplayExtensionMethodStyle
     * Determines how extension methods are displayed.
     */
    public $ExtensionMethodStyle;

    /**
     * @var \Microsoft\CodeAnalysis\SymbolDisplayPropertyStyle
     * Determines how properties are displayed. For example, "Prop" vs "Prop { get; set; }" in C# or "Prop" vs. "ReadOnly Prop" in Visual Basic.
     */
    public $PropertyStyle;

    /**
     * @var \Microsoft\CodeAnalysis\SymbolDisplayLocalOptions
     * Determines how local variables are displayed.
     */
    public $LocalOptions;

    /**
     * @var \Microsoft\CodeAnalysis\SymbolDisplayKindOptions
     * Determines which kind keywords should be included when displaying symbols.
     */
    public $KindOptions;

    /**
     * @var \Microsoft\CodeAnalysis\SymbolDisplayMiscellaneousOptions
     * Determines other characteristics of how symbols are displayed.
     */
    public $MiscellaneousOptions;

    /**
     * Creates a copy of the SymbolDisplayFormat but with replaced set of .
     * @param \Microsoft\CodeAnalysis\SymbolDisplayMiscellaneousOptions $options An object representing how miscellaneous symbols will be formatted.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, with a replaced set of .
     */
    public function WithMiscellaneousOptions($options) {}

    /**
     * Creates a copy of the SymbolDisplayFormat but with an additional set of .
     * @param \Microsoft\CodeAnalysis\SymbolDisplayMiscellaneousOptions $options An object specifying additional parameters for how miscellaneous symbols will be formatted.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, with an additional set of .
     */
    public function AddMiscellaneousOptions($options) {}

    /**
     * Creates a copy of the SymbolDisplayFormat without the specified .
     * @param \Microsoft\CodeAnalysis\SymbolDisplayMiscellaneousOptions $options An object specifying which parameters should not be applied to how miscellaneous symbols will be formatted.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, without the specified .
     */
    public function RemoveMiscellaneousOptions($options) {}

    /**
     * Creates a copy of the SymbolDisplayFormat but with replaced set of .
     * @param \Microsoft\CodeAnalysis\SymbolDisplayGenericsOptions $options An object specifying how generic symbols will be formatted.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, with a replaced set of .
     */
    public function WithGenericsOptions($options) {}

    /**
     * Creates a copy of the SymbolDisplayFormat but with an additional set of .
     * @param \Microsoft\CodeAnalysis\SymbolDisplayGenericsOptions $options An object specifying additional parameters for how generic symbols will be formatted.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, with an additional set of .
     */
    public function AddGenericsOptions($options) {}

    /**
     * Creates a copy of the SymbolDisplayFormat but with a set of  stripped away from the original object.
     * @param \Microsoft\CodeAnalysis\SymbolDisplayGenericsOptions $options An object specifying which parameters should not be applied to how generic symbols will be formatted.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, with a set of  stripped away from the original object.
     */
    public function RemoveGenericsOptions($options) {}

    /**
     * Creates a copy of the SymbolDisplayFormat but with replaced set of .
     * @param \Microsoft\CodeAnalysis\SymbolDisplayMemberOptions $options An object specifying how members will be formatted.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, with a replaced set of .
     */
    public function WithMemberOptions($options) {}

    /**
     * Creates a copy of the SymbolDisplayFormat but with an additional set of .
     * @param \Microsoft\CodeAnalysis\SymbolDisplayMemberOptions $options An object specifying additional parameters for how members will be formatted.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, with an additional set of .
     */
    public function AddMemberOptions($options) {}

    /**
     * Creates a copy of the SymbolDisplayFormat but with a set of  stripped away from the original object.
     * @param \Microsoft\CodeAnalysis\SymbolDisplayMemberOptions $options An object specifying which parameters should not be applied to how members will be formatted.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, with a set of  stripped away from the original object.
     */
    public function RemoveMemberOptions($options) {}

    /**
     * Creates a copy of the SymbolDisplayFormat but with replaced set of .
     * @param \Microsoft\CodeAnalysis\SymbolDisplayKindOptions $options An object specifying parameters with which symbols belonging to kind keywords should be formatted.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, with a replaced set of .
     */
    public function WithKindOptions($options) {}

    /**
     * Creates a copy of the SymbolDisplayFormat but with an additional set of .
     * @param \Microsoft\CodeAnalysis\SymbolDisplayKindOptions $options An object specifying additional parameters with which symbols belonging to kind keywords should be formatted.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, with an additional set of .
     */
    public function AddKindOptions($options) {}

    /**
     * Creates a copy of the SymbolDisplayFormat but with a set of  stripped away from the original object.
     * @param \Microsoft\CodeAnalysis\SymbolDisplayKindOptions $options The settings that determine other characteristics of how symbols are displayed.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, with a set of  stripped away from the original object.
     */
    public function RemoveKindOptions($options) {}

    /**
     * Creates a copy of the SymbolDisplayFormat but with replaced set of .
     * @param \Microsoft\CodeAnalysis\SymbolDisplayParameterOptions $options An object specifying how parameters should be formatted.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, with a replaced set of .
     */
    public function WithParameterOptions($options) {}

    /**
     * Creates a copy of the SymbolDisplayFormat but with an additional set of .
     * @param \Microsoft\CodeAnalysis\SymbolDisplayParameterOptions $options An object specifying additional parameters on how parameters should be formatted.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, with an additional set of .
     */
    public function AddParameterOptions($options) {}

    /**
     * Creates a copy of the SymbolDisplayFormat but with a set of  stripped away from the original object.
     * @param \Microsoft\CodeAnalysis\SymbolDisplayParameterOptions $options An object specifying parameters that should not be applied when formatting parameters.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, with a set of  stripped away from the original object.
     */
    public function RemoveParameterOptions($options) {}

    /**
     * Creates a copy of the SymbolDisplayFormat but with replaced .
     * @param \Microsoft\CodeAnalysis\SymbolDisplayGlobalNamespaceStyle $style An object specifying parameters on how namespace symbols should be formatted.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, with a replaced set of .
     */
    public function WithGlobalNamespaceStyle($style) {}

    /**
     * Creates a copy of the SymbolDisplayFormat but with replaced set of .
     * @param \Microsoft\CodeAnalysis\SymbolDisplayLocalOptions $options An object specifying parameters on how symbols belonging to locals should be formatted.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, with a replaced set of .
     */
    public function WithLocalOptions($options) {}

    /**
     * Creates a copy of the SymbolDisplayFormat but with an additional set of .
     * @param \Microsoft\CodeAnalysis\SymbolDisplayLocalOptions $options An object specifying additional parameters on how symbols belonging to locals should be formatted.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, with an additional set of .
     */
    public function AddLocalOptions($options) {}

    /**
     * Creates a copy of the SymbolDisplayFormat but with a set of  stripped away from the original object.
     * @param \Microsoft\CodeAnalysis\SymbolDisplayLocalOptions $options An object specifying parameters that should not be applied when formatting symbols belonging to locals.
     * @return \Microsoft\CodeAnalysis\SymbolDisplayFormat A duplicate of the SymbolDisplayFormat, with a set of  stripped away from the original object.
     */
    public function RemoveLocalOptions($options) {}

}
