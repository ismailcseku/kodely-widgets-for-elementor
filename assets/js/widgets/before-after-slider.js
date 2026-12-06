(function ($) {
	'use strict';

	function initSliders($scope) {
		if (!$.isFunction($.fn.twentytwenty)) {
			return;
		}
		var $root = ($scope && typeof $scope.find === 'function') ? $scope : $(document);
		$root.find('.twentytwenty-container').addBack('.twentytwenty-container').each(function () {
			var $this = $(this);
			if ($this.data('kodelyTwentytwenty') || $this.find('img').length < 2) {
				return;
			}
			$this.data('kodelyTwentytwenty', true);
			var dataOffset = $this.data('offset-percent');
			var dataOverlay = $this.data('no-overlay');
			$this.twentytwenty({
				default_offset_pct: (dataOffset === undefined) ? 0.5 : dataOffset,
				orientation: $this.data('orientation') || 'horizontal',
				before_label: $this.data('before-label') || 'Before',
				after_label: $this.data('after-label') || 'After',
				no_overlay: (dataOverlay === undefined) ? true : !!dataOverlay
			});
		});
	}

	$(window).on('elementor/frontend/init', function () {
		elementorFrontend.hooks.addAction('frontend/element_ready/tm-ele-before-after-slider.default', initSliders);
	});

	$(function () {
		initSliders($(document));
	});
})(jQuery);
