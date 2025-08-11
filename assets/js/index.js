import "../scss/main.scss";

(function ($) {
  $(document).ready(function () {
    var codeck = {
      init: function () {
        console.log("CODECK Init");
        this.test();
      },

      test: function () {
        console.log(";test");
      },
    };

    codeck.init();
  });
})(jQuery);
