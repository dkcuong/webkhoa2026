function numberFormat(e, n, t, i) {
    e = (e + "").replace(/[^0-9+\-Ee.]/g, "");
    let r, a, o, d = isFinite(+e) ? +e : 0, h = isFinite(+n) ? Math.abs(n) : 0, l = void 0 === i ? "," : i,
        g = void 0 === t ? "." : t, u = "";
    return 3 < (u = (h ? (r = d, a = h, o = Math.pow(10, a), "" + (Math.round(r * o) / o).toFixed(a)) : "" + Math.round(d)).split("."))[0].length && (u[0] = u[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, l)), (u[1] || "").length < h && (u[1] = u[1] || "", u[1] += new Array(h - u[1].length + 1).join("0")), u.join(g)
}

function calOrderTotal() {
    let total = 0;
    $("[name='input-qty']").each(function () {
        let inputQty = $(this);
        let tr = inputQty.closest('tr');
        let qty = inputQty.val().trim();
        if (qty == '' || isNaN(qty) || qty <= 0)
            qty = 1;
        qty = parseInt(qty);
        qty = Math.min(10, qty);
        inputQty.val(qty);
        let price = parseInt(inputQty.data('price'));
        let subTotal = price * qty;
        total += subTotal;
        tr.find('.td-total').text(numberFormat(subTotal, 0, '', '.') + '₫');
    });
    $('#total').text(numberFormat(total, 0, '', '.') + '₫');
}

function nextStep(i) {
    $('.step.active').removeClass('active');
    $('.step').eq(i - 1).addClass('active');
    $('.tab').eq(i - 1).show();
    if (i - 2 > -1) {
        for (let j = 0; j <= i - 2; j++) {
            $('.step-line').eq(j).addClass('active');
            $('.step').eq(j).addClass('passed');
            $('.tab').eq(j).hide();
        }
    }
    if (i == 3) {
        $('#contain-table-cart').append($('.table-cart')[0].outerHTML);
        let table = $('#contain-table-cart .table-cart');
        table.addClass('inactive').removeClass('table-hover');
        table.find('thead').removeClass('thead-light');
        table.find('.input-qty').each(function () {
            $(this).after($(this).val());
            $(this).detach();
        });
        for (let i of ["name", "email", "phone", "note", "address"]) {
            $('#show-' + i + ' span').html($('.form-info [name="' + i + '"]').val())
        }
    }
    if (i == 4) {
        getFundiinInfo();
    }
    window.location = cartUrl + '/?step=' + step + '#step-' + i;
}

function getFundiinInfo() {
    let options = {
        method: "GET",
        cache: false,
        async: true,
        url: 'https://fundiin.vn/merchant-gateway/api/merchant-website-ui-config/checkout/get-by-domain?domain=' + websiteUrl
    };
    return $.ajax(options).fail(function (jqXHR, textStatus, errorThrown) {
        $(".pay-type-fundiin").removeClass('d-block').hide();
    }).done(function (data) {
        $(".pay-type-fundiin").find('.image-1').attr('src', data.logo_image || '');
        $(".pay-type-fundiin").find('.title').text(data.title_text || '');
        $(".pay-type-fundiin").find('.image-2').attr('src', data.promotion_image || '');
        $(".pay-type-fundiin").find('.desc').html(data.description || '')
    })
}

$(function () {
    $(".delete-item").click(function () {
        $(this).closest('tr').detach();
        calOrderTotal();
    });
    $("[name='input-qty']").change(function () {
        calOrderTotal();
    });
    $('.steps').on('click', '.step.passed', function () {
        window.location = cartUrl + '/?step=' + ($(".step").index($(this)) + 1);
    });
    $('.pay-type').click(function () {
        if (isBlock)
            return false;
        $('.pay-type.active').removeClass('active');
        $(this).addClass('active');
    });
    $('.next-3').click(function () {
        let data = {};
        for (let i of ["name", "email", "phone", "note", "address"]) {
            let control = $('.form-info [name="' + i + '"]');
            let val = control.val();
            val = val.trim();
            if (val == '' && i != 'note') {
                alert('Vui lòng nhập "' + control.closest('.row').find('label').text() + '". Cảm ơn quý khách hàng!');
                control.focus();
                return false;
            }
            data[i] = val;
        }
        return true;
    });
    $('.next-2').click(function () {
        nextStep(2);
    });
    $('.edit-table').click(function () {
        $('.will-hide').hide();
        $('.will-show').show().removeClass('will-show');
        $('.table-cart').removeClass('inactive');
        $('.table-cart .input-qty').prop('readonly', false);
    });
    $('.end-edit').click(function () {
        let details = [];
        $(".table-cart tr").each(function () {
            let tr = $(this);
            if (tr.find('.input-qty').length == 0) {
                return;
            }
            let qty = tr.find('.input-qty').val().trim();
            details.push({qty: qty, product_id: tr.data('product-id'), price_id: tr.data('price-id')});
        });
        ajax('/ajax/update-cart', {'details': details}).done(function () {
            calOrderTotal();
            nextStep(2);
        });
    });
    if (window.location.hash.indexOf('#step-') > -1) {
        nextStep(parseInt(window.location.hash.replace('#step-', '')));
    } else {
        if (step > 1) {
            nextStep(step);
        }
    }
    $('.tabs').show();
});