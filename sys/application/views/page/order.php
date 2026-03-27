<?php
$orders = [];
foreach (scandir(dirname(FCPATH) . '/data/order') as $file) {
    if ($file == '.' || $file == '..')
        continue;
    $orders[$file] = json_decode(file_get_contents(dirname(FCPATH) . '/data/order/' . $file), true);
}
list(, , , $products) = include_once dirname(FCPATH) . '/data/category.php';
?>
<style>
    body {
        font-family: Arial;
        overflow-y: scroll
    }

    table {
        max-width: 100%;
        border-spacing: 0;
        width: 100%;
    }

    td, th {
        border-bottom: 1px solid #e5e5e5;
        padding: 8px;
        border-left: 1px solid #e5e5e5;
    }

    table table td, table table th {
        border-left: none;
    }

    table table {
        width: 700px;
    }

    td {
        text-align: left;
        vertical-align: top;
        line-height: 23px
    }

    .th-group {
        text-align: left;
        cursor: pointer;
    }

    .td-total {
        text-align: right;
    }

    .td-sub {
        text-align: right;
    }

    .td-qty {
        width: 1px;
        white-space: nowrap;
    }

    .td-image img {
        max-width: 100px;
        max-height: 100px;
    }

    .td-no, .td-id {
        width: 1px;
        text-align: center;
    }

    .td-time {
        text-align: center;
        width: 1px;
        white-space: nowrap;
    }

    .hide td {
        display: none;
    }
</style>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<table>
    <tr>
        <th>#</th>
        <th>ID</th>
        <th>Ngày đặt hàng</th>
        <th>Họ tên</th>
        <th>SĐT</th>
        <th>Email</th>
        <th>Địa chỉ</th>
        <th>Ghi chú</th>
        <th>Tổng tiền</th>
    </tr>
    <?php
    $k = 1;
    krsort($orders);
    $str='';
    foreach ($orders as $order) {
        ?>
        <tr class="th-group" data-group="<?php echo $k; ?>">
            <td class="td-no">#<?php echo $k; ?></td>
            <td class="td-id"><?php echo $order['id']; ?></td>
            <td class="td-time"><?php echo date("H:i d/m/Y", $order['id']); ?></td>
            <td><?php echo $order['name']; ?></td>
            <td><?php echo $order['phone']; ?></td>
            <td><?php echo $order['email']; ?></td>
            <td><?php echo $order['address']; ?></td>
            <td><?php echo $order['note']; ?></td>
            <td class="td-total"></td>
        </tr>
        <tr data-in-group="<?php echo $k; ?>" class="hide">
            <td colspan="9">
                <table>
                    <?php
                    $i = 0;
                    $total = 0;
                    foreach ($order['details'] as $detail) {
                        $productId = $detail['product_id'];
                        $product = $products[$productId] ?? [];
                        ?>
                        <tr>
                            <td class="td-no">#<?php echo $i + 1; ?></td>
                            <td class="td-image"><img src="<?php echo $product['image1']; ?>"/></td>
                            <td class="td-name"><?php echo $product['name']; ?></td>
                            <td class="td-price"><?php echo $product['price'];?></td>
                            <td class="td-qty">x <?php echo $detail['qty']; ?></td>
                            <td class="td-sub"><?php echo number_format($detail['qty'] * $product['int_price'], 0, '', '.'); ?>₫</td>
                        </tr>
                        <?php
                        $total += $detail['qty'] * $product['int_price'];
                        $i++;
                    }
                    $total = number_format($total, 0, '', '.') . '₫';
                    ?>
                </table>
            </td>
        </tr>
        <?php
        $str .= '$("[data-group=\'' . $k . '\'] .td-total").text("' . $total . '");';
        $k++;
    }
    ?>
</table>
<script>
    $(function () {
        <?php echo $str;?>
        $(".th-group").click(function () {
            var group = $(this).data('group');
            $("[data-in-group='" + group + "']").toggleClass('hide');
        })
    })
</script>