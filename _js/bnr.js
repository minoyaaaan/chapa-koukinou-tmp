(function($) {

$(function () {

    var $bnr = $(".Bnr");
    var trigger = $(window).height() * 0.7;
    var visible = true;

    $bnr.show();

    $(window).on("scroll", function () {

        if ($(window).scrollTop() >= trigger && visible) {
            visible = false;
            $bnr.stop(true, false).fadeOut(600);
        }

        if ($(window).scrollTop() < trigger && !visible) {
            visible = true;
            $bnr.stop(true, false).fadeIn(600);
        }

    });

    $(".Bnr .close a").on("click", function(e){
        e.preventDefault();
        $bnr.fadeOut(300);
        $(window).off("scroll");
    });

});

})(jQuery);