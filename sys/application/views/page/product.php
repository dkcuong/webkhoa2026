<?php
list(, $categories, $vendors, $products) = include_once dirname(FCPATH) . '/data/category.php';
if (!empty($_POST['is_update'])) {
    $val = $_POST['value'];
    $id = $_POST['id'];
    $key = $_POST['key'];
    $val = trim($val);
    if (in_array($key, ['name', 'price', 'sku'])) {
        $val = str_replace(["\n", "\r", "\t"], "", $val);
    }
    if (in_array($key, ['price'])) {
        $val = intval($val);
    }
	$replace=in_array($key, ['name', 'note', 'sku'])?'`':'';
	$val = str_replace(["'", '"'], $replace, $val);	
    $id = str_replace(["'", '"'], "", $id);
    $key = str_replace(["'", '"'], "", $key);
    global $link;
    $query = "UPDATE tbl_product SET `$key`='" . $val . "' WHERE id=" . $id;
    $result = mysqli_query($link, $query);
    var_dump($result);
    die();
}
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

    td {
        text-align: left;
        vertical-align: top;
        line-height: 23px
    }

    .td-image {
        width: 100px;
    }

    .td-image img {
        max-width: 100px;
        max-height: 100px;
    }

    .td-id {
        text-align: center;
    }

    .td-check {
        width: 1px;
        text-align: center;
    }

    td select {
        display: block;
        width: 100%;
    }

    td textarea {
        display: block;
        width: 100%;
        height: 100%;
    }
</style>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<table>
    <tr>
        <th width="10px">ID</th>
        <th>Hình ảnh</th>
        <th width="200px">Tên</th>
        <th width="80px">SKU</th>
        <th width="80px">Giá</th>
        <th width="120px">Danh mục</th>
        <th width="120px">Hãng</th>
        <th>Mới</th>
        <th>Bán<br>chạy</th>
        <th>Đặc<br>trưng</th>
        <th>Thông tin sản phẩm</th>
    </tr>
    <?php
    foreach ($products as $product) {
        ?>
        <tr data-id="<?php echo $product['id']; ?>">
            <td class="td-id"><?php echo $product['id']; ?></td>
            <td class="td-image"><?php if (file_exists(dirname(FCPATH) . '/img/product/' . $product['id'] . '.png')) { ?><img src="<?php echo $product['image1']; ?>"/><?php } ?></td>
            <td><textarea rows="10" name="name"><?php echo $product['name']; ?></textarea></td>
            <td><textarea rows="10" name="sku"><?php echo $product['sku']; ?></textarea></td>
            <td><textarea rows="10" name="price" style="text-align: right"><?php echo $product['int_price']; ?></textarea></td>
            <td>
                <select name="category">
                    <option value="0">- Chọn -</option>
                    <?php foreach ($categories as $k => $v) { ?>
                        <option <?php echo $v == $product['category'] ? 'selected' : ''; ?> value="<?php echo $k; ?>"><?php echo $v; ?></option>
                    <?php } ?>
                </select>
            </td>
            <td>
                <select name="vendor">
                    <option value="0">- Chọn -</option>
                    <?php foreach ($vendors as $k => $v) { ?>
                        <option <?php echo $v == $product['vendor'] ? 'selected' : ''; ?> value="<?php echo $k; ?>"><?php echo $v; ?></option>
                    <?php } ?>
                </select>
            </td>
            <td class="td-check"><input type="checkbox" <?php echo $product['is_new'] == 1 ? "checked" : ""; ?> name="is_new"/></td>
            <td class="td-check"><input type="checkbox" <?php echo $product['is_hot'] == 1 ? "checked" : ""; ?> name="is_hot"/></td>
            <td class="td-check"><input type="checkbox" <?php echo $product['is_feature'] == 1 ? "checked" : ""; ?> name="is_feature"/></td>
            <td class="td-note"><textarea rows="10" name="note"><?php echo $product['note']; ?></textarea></td>
        </tr>
        <?php
    }
    ?>
</table>
<script>
    function update(id, key, value) {
        $.ajax({
            url: '/sys/?p=product',
            method: 'POST',
            data: {
                is_update: 1,
                key: key,
                id: id,
                value: value
            },
            success: function (response) {
                console.log('Thành công:', response);
            },
            error: function (xhr, status, error) {
                console.error('Lỗi:', error);
            }
        });
    }

    $(function () {
        $("textarea").blur(function () {
            update($(this).closest('tr').data('id'), $(this).attr('name'), $(this).val());
        });
        $(":checkbox").click(function () {
            update($(this).closest('tr').data('id'), $(this).attr('name'), $(this).prop('checked') ? 1 : 0);
        });
        $("select").change(function () {
            update($(this).closest('tr').data('id'), $(this).attr('name'), $(this).val());
        });
    })
</script>