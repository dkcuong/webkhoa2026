<?php
function windowLocation($url, $message = '')
{
    $html = "<script>";
    if ($message)
        $html .= "alert('$message');";
    $html .= "window.location='$url';</script>";
    echo $html;
    die();
}

function stringContain($haystack, $needle)
{
    if (empty($haystack))
        return false;
    return strpos($haystack, $needle) !== false;
}

function validateOrderInfo()
{
    //kiểm tra họ tên
    $name = $_SESSION['order']['name'];
    if (empty($name))
        return ['ECODE_2', 'Vui lòng nhập "Họ tên". Cảm ơn quý khách hàng!'];

    //kiểm tra số điện thoại
    $phone = $_SESSION['order']['phone'];
    if (empty($phone))
        return ['ECODE_2', 'Vui lòng nhập "Điện thoại di động". Cảm ơn quý khách hàng!'];
    if (strlen($phone) < 10 || !preg_match("/^[0-9 ]+$/", $phone))
        return ['ECODE_20', '"Điện thoại di động" không hợp lệ (chỉ được phép nhập số và khoảng trắng, tối thiểu 10 số). Vui lòng nhập lại. Cảm ơn quý khách hàng!'];
    $_SESSION['order']['phone'] = $phone;

    //kiểm tra email
    $email = $_SESSION['order']['email'];
    if (empty($email))
        return ['ECODE_2', 'Vui lòng nhập "Email". Cảm ơn quý khách hàng!'];
    if (!stringContain($email, '@') || !stringContain($email, '.'))
        return ['ECODE_10', '"Email" không hợp lệ. Vui lòng nhập lại. Cảm ơn quý khách hàng!'];

    //kiểm tra địa chỉ
    $address = $_SESSION['order']['address'];
    if (empty($address))
        return ['ECODE_2', 'Vui lòng nhập "Địa chỉ". Cảm ơn quý khách hàng!'];
    if (strlen($address) > 255 || !stringContain($address, ' '))
        return ['ECODE_40', '"Địa chỉ" không hợp lệ. Vui lòng nhập lại. Cảm ơn quý khách hàng!'];

    //
    return ['ECODE_1', ''];
}

function page($data, $config)
{
    $action = ($_POST['action'] ?? "");
    if ($action == 'add-to-cart') {
        $productId = intval($_POST['product_id'] ?? 0);
        $qty = intval($_POST['qty'] ?? 1);
        if (empty($_SESSION['order']['details'])) {
            $_SESSION['order']['details'] = [];
        }
        $maxItem = 5;
        $item = [
            'qty' => 0,
            'product_id' => $productId,
        ];
        $key = $_POST['product_id'];
        if (empty($_SESSION['order']['details'][$key])) {
            if (count($_SESSION['order']['details']) > $maxItem - 1) {
                windowLocation('/gio-hang/?step=1', "Xin lỗi, giỏ hàng của quý khách đã vượt quá $maxItem món. Vui lòng hoàn tất đặt hàng và đặt thêm giỏ hàng mới. Cảm ơn quý khách hàng!");
            }
            $_SESSION['order']['details'][$key] = $item;
        }
        $_SESSION['order']['details'][$key]['qty'] += $qty;
        windowLocation('/gio-hang/?step=1');
    } else if ($action == 'update-info') {
        foreach (["name", "phone", "email", "note", "address"] as $field) {
            $_SESSION['order'][$field] = $_POST[$field] ?? '';
        }
        list($errorCode, $message) = validateOrderInfo();
        if ($errorCode == 'ECODE_1') {
            windowLocation('/gio-hang/?step=3');
        }
        windowLocation('/gio-hang/?step=2', $message);
    } else if ($action == 'submit') {
        if (empty($_SESSION['order']['details']))
            windowLocation('/gio-hang/?step=1');
        list($errorCode, $message) = validateOrderInfo();
        if ($errorCode != 'ECODE_1') {
            windowLocation('/gio-hang/?step=2', $message);
        }
        $_SESSION['order']['id'] = $orderId = time();
        $fp = fopen(FCPATH . '/data/order/' . $orderId . '.json', 'w+');
        fwrite($fp, json_encode($_SESSION['order']));
        fclose($fp);
        unset($_SESSION['order']);
        windowLocation('/hoan-tat-dat-hang?id=' . $orderId, $message);
    }
    $step = $_GET['step'] ?? 1;
    $order = $_SESSION['order'] ?? [];
    $details = $order['details'] ?? [];
    $steps = [
        1 => 'Kiểm tra<span class="d-xl-inline-block d-block px-1"></span>giỏ hàng',
        2 => 'Nhập thông tin<span class="d-xl-inline-block d-block px-1"></span>người mua',
        3 => 'Xác nhận<span class="d-xl-inline-block d-block px-1"></span>đơn hàng',
    ];
    ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link href="/css/cart.css?v=<?php echo VER; ?>" rel="stylesheet" type="text/css" media="all">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    <script src="/js/cart.js?v=<?php echo VER; ?>" type="text/javascript"></script>
    <script>
        var step =<?php echo $step;?>;
        var cartUrl = "/gio-hang";
        var websiteUrl = "http://phutthinhtek.com";
    </script>
    <div class="container payment-form py-5">
        <div class="row">
            <div class="col-md-12">
                <div class="mb-5 steps d-flex">
                    <?php foreach ($steps as $i => $step) { ?>
                        <div class="<?php echo $i == 1 ? 'active' : ''; ?> step">
                            <div class="step-icon mb-4"><?php echo $i; ?></div>
                            <div class="step-label mt-0 mb-4 heading h3"><?php echo $step; ?></div>
                        </div>

                        <?php if ($i < 3) { ?>
                            <div class="step-line">
                                <div class="dashed-line mb-4">
                                    &nbsp;
                                    <p class="dot-line"></p>
                                    <i class="fa fa-angle-right"></i>
                                </div>
                                <div class="step-label mt-0 mb-4 heading h3">
                                    &nbsp;<span class="d-xl-inline-block d-block px-1"></span>&nbsp;
                                </div>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>
                <div class="tabs collapse">
                    <div class="tab">
                        <div class="mb-5 info px-5 py-3">
                            <div class="heading h2 my-4">Bước 1. Kiểm tra giỏ hàng</div>
                            <?php if (count($details) == 0) { ?>
                                <p class="font-weight-bold">Hiện tại giỏ hàng của quý khách chưa có sản phẩm. Vui lòng nhấn
                                    <a class="bg-secondary i-button" href="/"><i class="fa fa-search"></i> Tìm kiếm</a> để tìm kiếm sản phẩm đưa vào giỏ hàng
                                </p>
                            <?php } else { ?>
                                <p class="font-weight-bold">Vui lòng kiểm tra lại thông tin giỏ hàng của quý khách ở bảng bên dưới đã chính xác và đầy đủ chưa?</p>
                                <p class="will-hide">Nếu đã chính xác, nhấn
                                    <span class="bg-primary i-button next-2"><i class="fa fa-check"></i> Xác nhận</span> để qua bước tiếp theo
                                </p>
                                <p class="will-hide">Nếu chưa chính xác, vui lòng nhấn
                                    <span class="edit-table bg-secondary i-button"><i class="fa fa-edit"></i> Chỉnh sửa</span> để điều chỉnh lại
                                </p>
                                <p class="will-show">Để xóa sản phẩm khỏi giỏ hàng, nhấn nút "Xóa" ở cột cuối của bảng</p>
                                <p class="will-show">Để thay đổi số lượng sản phẩm đã đặt, nhập số khác vào cột "Số lượng"</p>
                                <p class="will-show">Để thêm sản phẩm khác vào giỏ hàng, nhấn
                                    <a class="bg-secondary i-button" href="/"><i class="fa fa-search"></i> Tìm kiếm</a>
                                </p>
                                <p class="will-show">Nếu đã hoàn tất chỉnh sửa, nhấn
                                    <span class="end-edit bg-primary i-button"><i class="fa fa-check"></i> Xác nhận</span> để lưu lại giỏ hàng và qua bước tiếp theo
                                </p>
                            <?php } ?>
                        </div>
                        <table class="table table-cart table-hover inactive">
                            <thead class="thead-light text-center">
                            <tr>
                                <th class="d-none d-sm-table-cell">STT</th>
                                <th></th>
                                <th>Sản phẩm</th>
                                <th>Số lượng</th>
                                <th class="d-none d-sm-table-cell">Đơn giá</th>
                                <th>Thành tiền</th>
                                <th class="td-icon d-none d-sm-table-cell will-show"></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $i = 0;
                            $total = 0;
                            foreach ($details as $key => $detail) {
                                $product = $config['products'][$detail['product_id']] ?? null;
                                if (!$product)
                                    continue;
                                $price = $product['int_price'];
                                $subTotal = 0;
                                if ($price > 0) {
                                    $subTotal = $detail['qty'] * $price;
                                }
                                $total += $subTotal;
                                ?>
                                <tr data-product-id="<?php echo $detail['product_id']; ?>">
                                    <td class="td-no text-center d-none d-sm-table-cell">#<?php echo $i + 1; ?></td>
                                    <td class="td-image">
                                        <img src="<?php echo $product['image1']; ?>"/>
                                    </td>
                                    <td>
                                        <?php echo $product['name']; ?>
                                        <div class="font-weight-bold mt-sm-3 mt-1">SKU: <?php echo $product['sku']; ?></div>
                                        <div class="d-sm-none d-block mt-1">
                                            <span class="font-weight-bold"><?php echo $product['price']; ?></span>
                                        </div>
                                    </td>
                                    <td class="td-qty text-center">
                                        <input type="number" readonly class="form-control text-center input-qty" name="input-qty" value="<?php echo $detail['qty']; ?>" min="1" max="10">
                                    </td>
                                    <td class="text-right td-price d-none d-sm-table-cell"><?php echo $product['price']; ?></td>
                                    <td class="text-right td-total">
                                        <?php echo number_format($subTotal, 0, "", "."); ?>₫
                                        <div class="badge badge-danger p-2 delete-item d-sm-none d-inline-block m-4 will-show">
                                            <h4 class="m-0"><i class="fa fa-times-circle mr-2"></i> Xóa</h4>
                                        </div>
                                    </td>
                                    <td class="td-icon d-none d-sm-table-cell will-show">
                                        <div class="badge badge-danger p-2 delete-item">
                                            <h4 class="m-0"><i class="fa fa-times-circle mr-2"></i> Xóa</h4>
                                        </div>
                                    </td>
                                </tr>
                                <?php $i++;
                            } ?>
                            <tr class="bg-light">
                                <td class="d-none d-sm-table-cell"></td>
                                <td></td>
                                <td></td>
                                <td><span class="d-table-cell d-sm-none font-weight-bold">Tổng</span></td>
                                <td class="font-weight-bold text-right d-none d-sm-table-cell">Tổng tiền</td>
                                <td>
                                    <div class="text-right" id="total"><?php echo number_format($total, 0, '', '.'); ?>₫</div>
                                </td>
                                <td class="td-icon d-none d-sm-table-cell will-show"></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="tab collapse">
                        <div class="mb-5 info px-5 py-3">
                            <div class="heading h2 my-4">Bước 2. Nhập thông tin người mua</div>
                            <p class="font-weight-bold">Vui lòng điền chính xác thông tin của quý khách vào form bên dưới để chúng tôi giao hàng.</p>
                            <p>Nhấn nút "Xác nhận thông tin" ở cuối form để qua bước tiếp theo. Cảm ơn quý khách hàng!</p>
                        </div>
                        <div class="form-info px-5 py-4">
                            <p>Các ô có dấu
                                <i class="fa fa-asterisk" style="vertical-align:middle"></i> là thông tin bắt buộc nhập
                            </p>
                            <form method="POST" action="/gio-hang">
                                <div class="row">
                                    <div class="col-12 col-sm-auto">
                                        <label for="">Họ tên <i class="fa fa-asterisk"></i></label>
                                    </div>
                                    <div class="col-12 col-sm">
                                        <input class="form-control" maxlength="50" placeholder="" type="text" name="name" id="form-element-name" value="<?php echo $order['name'] ?? ""; ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-sm-auto">
                                        <label for="">Số điện thoại <i class="fa fa-asterisk"></i></label>
                                    </div>
                                    <div class="col-12 col-sm">
                                        <input class="form-control " maxlength="20" placeholder="" type="text" name="phone" id="form-element-phone" value="<?php echo $order['phone'] ?? ""; ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-sm-auto">
                                        <label for="">Email <i class="fa fa-asterisk"></i></label>
                                    </div>
                                    <div class="col-12 col-sm">
                                        <input class="form-control " maxlength="40" placeholder="" type="text" name="email" id="form-element-email" value="<?php echo $order['email'] ?? ""; ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-sm-auto">
                                        <label for="">Địa chỉ giao hàng <i class="fa fa-asterisk"></i></label>
                                    </div>
                                    <div class="col-12 col-sm">
                                        <textarea class="form-control " placeholder="" type="text" name="address" id="form-element-address"><?php echo $order['address'] ?? ""; ?></textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-sm-auto">
                                        <label for="">Ghi chú đơn hàng<span class="d-inline-block d-sm-block px-1"></span>(nếu có)</label>
                                    </div>
                                    <div class="col-12 col-sm">
                                        <textarea class="form-control " placeholder="" type="text" name="note" id="form-element-note"><?php echo $order['note'] ?? ""; ?></textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col text-center">
                                        <button type="submit" name="action" value="update-info" class="bg-primary i-button next-3">
                                            <i class="fa fa-check"></i> Xác nhận thông tin
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="tab collapse">
                        <form action="/gio-hang" method="POST">
                            <div class="mb-5 info px-5 py-3">
                                <div class="heading h2 my-4">Bước 3. Xác nhận đơn hàng</div>
                                <p class="font-weight-bold">Vui lòng kiểm tra lại thông tin đơn hàng của quý khách lần cuối trước khi gửi đơn.</p>
                                <p>Nếu đã chính xác, nhấn
                                    <button type="submit" value="submit" name="action" class="bg-primary i-button next-4">
                                        <i class="fa fa-check"></i> Xác nhận
                                    </button>
                                    để hoàn tất đặt hàng
                                </p>
                                <p>Nếu chưa chính xác, nhấn
                                    <a href="/gio-hang/?step=1'; ?>"><span class="bg-secondary i-button"><i class="fa fa-arrow-left"></i> Quay về B1</span></a> để điều chỉnh giỏ hàng hoặc nhấn
                                    <a href="/gio-hang/?step=2'; ?>"><span class="bg-secondary i-button"><i class="fa fa-arrow-left"></i> Quay về B2</span></a> để điều chỉnh thông tin người mua
                                </p>
                            </div>
                        </form>
                        <div class="div-confirm-order">
                            <div class="row">
                                <div class="col-lg-4 col-12 mb-4">
                                    <div class="left px-5">
                                        <div class="heading h3 border-silver border-bottom pb-3 mt-3 mb-3 clearfix">
                                            <i class="fa fa-check float-left mr-3"></i> Thông tin người mua đã xác nhận
                                        </div>
                                        <p id="show-name" class="mb-2">Họ tên khách hàng:
                                            <span class="font-weight-bold"></span></p>
                                        <p id="show-phone" class="mb-2">Số điện thoại:
                                            <span class="font-weight-bold"></span></p>
                                        <p id="show-email" class="mb-2">Email: <span class="font-weight-bold"></span>
                                        </p>
                                        <p id="show-address" class="mb-2">Địa chỉ giao hàng:
                                            <span class="font-weight-bold"></span></p>
                                        <p id="show-note" class="mb-2">Ghi chú đơn hàng:
                                            <span class="font-weight-bold"></span></p>
                                    </div>
                                </div>
                                <div class="col-lg-8 col-12">
                                    <div class="right">
                                        <div class="heading h3 px-5 border-silver border-bottom pb-3 mt-3 mb-0 clearfix">
                                            <i class="fa fa-check float-left mr-3"></i> Giỏ hàng đã xác nhận
                                        </div>
                                        <div id="contain-table-cart"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}