$(function () {
    $(".product .tab").click(function () {
        $(".product .tab").removeClass('active');
        $(this).addClass('active');
        $(".product .tabs .content.active").removeClass('active');
        $(".product .tabs .content").eq($(this).data("index")).addClass('active');
    })
    $(".quantity .r").click(function () {
        let q = parseInt($(".quantity input").val());
        if (q < 10)
            $(".quantity input").val(q + 1);
    });
    $(".quantity .l").click(function () {
        let q = parseInt($(".quantity input").val());
        if (q > 1)
            $(".quantity input").val(q - 1);
    });
});