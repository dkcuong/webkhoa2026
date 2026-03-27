$(function () {
    $(".template-product .product-tab .custom-tab").each(function (index) {
        $('.nav-tabs').append('<li class="tab-item"> <a href="#tab' + index + '" class="nav-link" data-toggle="tab" role="tab">' + $(this).find('.title').html() + '</a> </li>');
        $('#tab-content').append('<div id="tab' + index + '" class="custom-desc tab-pane fade in">' + $(this).find('.description').html() + '</div>');
        $(this).remove();
    });

    if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
        $(".zalo-link").each(function(){
			$(this).attr('href', $(this).attr('href').replace('https://chat.zalo.me/?phone=','https://zalo.me/'));
		})
    }

    $("#_desktop_cart").click(function () {
        window.location = '/gio-hang';
        return false;
    })
});