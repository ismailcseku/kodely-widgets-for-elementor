(function ($) {
  "use strict";

  var WidgetTeamBlockStyle32Handler = function ($scope) {
    if (!$scope || typeof $scope.find !== "function") {
      return;
    }

    var $items = $scope.find(".team-current-theme1");
    if (!$items.length) {
      return;
    }

    if (!$items.filter(".active").length) {
      $items.eq(Math.min(1, $items.length - 1)).addClass("active");
    }

    $items.on("mouseenter", function () {
      $items.not(this).removeClass("active");
      $(this).addClass("active");
    });
  };

  $(window).on("elementor/frontend/init", function () {
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/tm-ele-team-block.skin-style32",
      WidgetTeamBlockStyle32Handler
    );
  });
})(jQuery);
