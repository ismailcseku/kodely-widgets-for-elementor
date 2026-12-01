/**
 * Visual skins manager screen.
 */
(function ($) {
	'use strict';

	$(function () {
		var $form = $('#kodely-skins-manager-form');

		if (!$form.length) {
			return;
		}

		var $cards = $form.find('.kodely-skins-card');
		var $inputs = $form.find('.kodely-skins-card__input');
		var $counter = $('#kodely-skins-enabled-count');

		function syncCardState($input) {
			$input.closest('.kodely-skins-card').toggleClass('is-enabled', $input.is(':checked'));
		}

		function updateCount() {
			$counter.text($inputs.filter(':checked').length);
		}

		function setChecked($targets, state) {
			$targets.prop('checked', state).each(function () {
				syncCardState($(this));
			});
			updateCount();
		}

		$inputs.on('change', function () {
			syncCardState($(this));
			updateCount();
		});

		$form.find('[data-kodely-bulk]').on('click', function () {
			var mode = $(this).data('kodely-bulk');
			var $visible = $cards.not('[hidden]');

			if ('recommended' === mode) {
				$visible.each(function () {
					var $card = $(this);
					var $input = $card.find('.kodely-skins-card__input');
					$input.prop('checked', 1 === $card.data('recommended'));
					syncCardState($input);
				});
				updateCount();
				return;
			}

			setChecked($visible.find('.kodely-skins-card__input'), 'enable' === mode);
		});

		$form.find('[data-kodely-group-bulk]').on('click', function () {
			var state = 'enable' === $(this).data('kodely-group-bulk');
			var $group = $(this).closest('.kodely-skins-group');
			setChecked($group.find('.kodely-skins-card').not('[hidden]').find('.kodely-skins-card__input'), state);
		});

		$('#kodely-skins-search').on('input', function () {
			var term = $.trim(this.value).toLowerCase();

			$cards.each(function () {
				var matches = !term || -1 !== String($(this).data('search')).indexOf(term);
				$(this).prop('hidden', !matches);
			});

			$form.find('.kodely-skins-group').each(function () {
				var $group = $(this);
				var visible = $group.find('.kodely-skins-card').not('[hidden]').length;
				$group.find('.kodely-skins-group__empty').prop('hidden', 0 !== visible);
			});
		});

		updateCount();
	});
})(jQuery);
