/**
 * Elementor-style "Motion Effects" and "Responsive" panels for every block.
 * No build step: uses the global wp.* packages.
 */
(function (wp) {
	'use strict';

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var addFilter = wp.hooks.addFilter;
	var createHigherOrderComponent = wp.compose.createHigherOrderComponent;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var SelectControl = wp.components.SelectControl;
	var RangeControl = wp.components.RangeControl;
	var ToggleControl = wp.components.ToggleControl;

	var ATTRS = {
		meAnimation: { type: 'string', default: '' },
		meAnimDelay: { type: 'number', default: 0 },
		meHideDesktop: { type: 'boolean', default: false },
		meHideTablet: { type: 'boolean', default: false },
		meHideMobile: { type: 'boolean', default: false }
	};

	// 1. Add the attributes to every block.
	addFilter('blocks.registerBlockType', 'mindseye/advanced-attrs', function (settings) {
		settings.attributes = Object.assign({}, settings.attributes, ATTRS);
		return settings;
	});

	// 2. Sidebar panels.
	var withPanels = createHigherOrderComponent(function (BlockEdit) {
		return function (props) {
			if (!props.isSelected) {
				return el(BlockEdit, props);
			}
			var a = props.attributes;
			var set = props.setAttributes;
			return el(
				Fragment,
				null,
				el(BlockEdit, props),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Motion Effects', initialOpen: false },
						el(SelectControl, {
							label: 'Entrance animation',
							value: a.meAnimation || '',
							options: [
								{ label: 'None', value: '' },
								{ label: 'Fade in', value: 'fade' },
								{ label: 'Fade up', value: 'fade-up' },
								{ label: 'Fade down', value: 'fade-down' },
								{ label: 'Fade from left', value: 'fade-left' },
								{ label: 'Fade from right', value: 'fade-right' },
								{ label: 'Zoom in', value: 'zoom-in' }
							],
							onChange: function (v) { set({ meAnimation: v }); },
							help: 'Plays once when the block scrolls into view. Skipped for visitors who prefer reduced motion.'
						}),
						a.meAnimation
							? el(RangeControl, {
								label: 'Delay (ms)',
								value: a.meAnimDelay || 0,
								min: 0,
								max: 1500,
								step: 50,
								onChange: function (v) { set({ meAnimDelay: v || 0 }); }
							})
							: null
					),
					el(
						PanelBody,
						{ title: 'Responsive', initialOpen: false },
						el(ToggleControl, {
							label: 'Hide on desktop (1025px and wider)',
							checked: !!a.meHideDesktop,
							onChange: function (v) { set({ meHideDesktop: v }); }
						}),
						el(ToggleControl, {
							label: 'Hide on tablet (768–1024px)',
							checked: !!a.meHideTablet,
							onChange: function (v) { set({ meHideTablet: v }); }
						}),
						el(ToggleControl, {
							label: 'Hide on mobile (under 768px)',
							checked: !!a.meHideMobile,
							onChange: function (v) { set({ meHideMobile: v }); },
							help: 'Hidden blocks still show in the editor, with a dashed outline.'
						})
					)
				)
			);
		};
	}, 'withMindsEyePanels');
	addFilter('editor.BlockEdit', 'mindseye/advanced-panels', withPanels);

	// 3. Mark hidden / animated blocks in the editor canvas.
	var withListClasses = createHigherOrderComponent(function (BlockListBlock) {
		return function (props) {
			var a = props.attributes || {};
			var cls = [];
			if (a.meHideDesktop || a.meHideTablet || a.meHideMobile) cls.push('me-editor-has-hide');
			if (a.meAnimation) cls.push('me-editor-has-anim');
			if (!cls.length) return el(BlockListBlock, props);
			return el(BlockListBlock, Object.assign({}, props, {
				className: [props.className, cls.join(' ')].filter(Boolean).join(' ')
			}));
		};
	}, 'withMindsEyeListClasses');
	addFilter('editor.BlockListBlock', 'mindseye/advanced-list-classes', withListClasses);
})(window.wp);
