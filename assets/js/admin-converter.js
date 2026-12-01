(function () {
	'use strict';

	var button = document.getElementById('kodely-download-json');
	var field = document.getElementById('kodely-converted-json');
	if (!button || !field) {
		return;
	}

	button.addEventListener('click', function () {
		var blob = new Blob([field.value], { type: 'application/json' });
		var link = document.createElement('a');
		link.href = URL.createObjectURL(blob);
		link.download = 'kodely-converted-layout.json';
		link.click();
		URL.revokeObjectURL(link.href);
	});
})();
