(function($) {
    'use strict';

    function getRandomValue(min, max) {
        return Math.floor(Math.random() * (max - min) + min);
    }

    function animateWhenVisible($el) {
        if (!$el.length || $el.hasClass('appeared')) {
            return;
        }

        var run = function() {
            if ($el.hasClass('appeared')) {
                return;
            }
            var value = $el.attr('data-value');
            var duration = parseInt($el.attr('data-animation-duration'), 10) || 2000;
            var delay = getRandomValue(10, 400);

            setTimeout(function() {
                if ($el.hasClass('appeared')) {
                    return;
                }
                if (typeof $el.animateNumbers === 'function') {
                    $el.animateNumbers(value, true, duration).addClass('appeared');
                } else {
                    $el.text(value).addClass('appeared');
                }
            }, delay);
        };

        var rect = $el[0].getBoundingClientRect();
        var viewHeight = window.innerHeight || document.documentElement.clientHeight;
        if (rect.width > 0 && rect.bottom > 0 && rect.top < viewHeight) {
            run();
            return;
        }

        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        run();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15 });
            observer.observe($el[0]);
            return;
        }

        // Fallback: jquery.appear when IntersectionObserver is unavailable.
        if (typeof $.fn.appear === 'function') {
            $el.appear();
            $el.on('appear', run);
            return;
        }

        run();
    }

    var WidgetFunfactAnimateNumberHandler = function($scope) {
        var $animate_number = ($scope && typeof $scope.find === 'function') ? $scope.find('.animate-number') : $();
        if (!$animate_number.length) {
            $animate_number = $('.animate-number');
        }
        $animate_number.each(function() {
            animateWhenVisible($(this));
        });
    };

    $(window).on('elementor/frontend/init', function() {
        var hooks = [
            'tm-ele-funfact-counter.default',
            'tm-ele-counter-block.default',
            'tm-ele-counter-block.skin-style1',
            'tm-ele-counter-block.skin-style2',
            'tm-ele-counter-block.skin-style3',
            'tm-ele-counter-block.skin-style4',
            'tm-ele-counter-block.skin-style5',
            'tm-ele-counter-block.skin-style6',
            'tm-ele-counter-block.skin-style7',
            'tm-ele-counter-block.skin-style8',
            'tm-ele-counter-block.skin-style9'
        ];
        hooks.forEach(function(hook) {
            elementorFrontend.hooks.addAction('frontend/element_ready/' + hook, WidgetFunfactAnimateNumberHandler);
        });
    });
})(jQuery);
