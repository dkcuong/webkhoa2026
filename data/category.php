<?php
function alias($str, $replace = "-", $allow = 'a-zA-Z0-9')
{
    $str = trim($str ?: "");
    $arr = [
        "a" => ["á", "à", "ả", "ã", "ạ", "â", "ấ", "ầ", "ẩ", "ẫ", "ậ", "ă", "ắ", "ằ", "ẳ", "ẵ", "ặ"],
        "A" => ["Á", "À", "Ả", "Ã", "Ạ", "Â", "Ấ", "Ầ", "Ẩ", "Ẫ", "Ậ", "Ă", "Ắ", "Ằ", "Ẳ", "Ẵ", "Ặ"],
        "o" => ["ó", "ò", "ỏ", "õ", "ọ", "ô", "ố", "ồ", "ổ", "ỗ", "ộ", "ơ", "ớ", "ờ", "ở", "ỡ", "ợ"],
        "O" => ["Ó", "Ò", "Ỏ", "Õ", "Ọ", "Ô", "Ố", "Ồ", "Ổ", "Ỗ", "Ộ", "Ơ", "Ớ", "Ờ", "Ở", "Ỡ", "Ợ"],
        "u" => ["ú", "ù", "ủ", "ũ", "ụ", "ư", "ứ", "ừ", "ử", "ữ", "ự"],
        "U" => ["Ú", "Ù", "Ủ", "Ũ", "Ụ", "Ư", "Ứ", "Ừ", "Ử", "Ữ", "Ự"],
        "e" => ["é", "è", "ẻ", "ẽ", "ẹ", "ê", "ế", "ề", "ể", "ễ", "ệ"],
        "E" => ["É", "È", "Ẻ", "Ẽ", "Ẹ", "Ê", "Ế", "Ề", "Ể", "Ễ", "Ệ"],
        "i" => ["í", "ì", "ĩ", "ị", "ỉ"],
        "I" => ["Í", "Ì", "Ĩ", "Ị", "Ỉ"],
        "y" => ["ỷ", "ỹ", "ỵ", "ý", "ỳ"],
        "Y" => ["Ỷ", "Ỹ", "Ỵ", "Ý", "Ỳ"],
        "d" => ["đ"],
        "D" => ["Đ"],
    ];
    foreach ($arr as $k => $v)
        $str = str_replace($v, $k, $str);
    $str = preg_replace('/[^' . $allow . ']/', ' ', $str);
    $str = preg_replace('/\s+/', ' ', $str);
    $str = trim($str);
    if ($replace != " ")
        $str = str_replace(" ", $replace, $str);
    return $str;
}
$categories = [
    1 => "Modem Router",
    2 => "Thiết Bị WiFi",
    3 => "Switch Mạng",
    4 => "Cáp Mạng và Phụ Kiện",
    5 => "Cáp Quang và Phụ Kiện",
    6 => "Cáp Đồng Trục",
    7 => "Camera",
    8 => "Thiết bị 3G/4G/5G",
];
$vendors = [
    10 => "APTek",
    28 => "B&Ton",
    6 => "Cisco",
    20 => "Commscope",
    21 => "DinTek",
    1 => "DrayTek",
    22 => "Dvcom",
    25 => "Focal",
    34 => "Hikvision",
    35 => "KBvision",
    23 => "LS",
    5 => "Mikrotik",
    30 => "Phụ kiện",
    3 => "Ruijie",
    24 => "Sacom",
    33 => "Sino",
    4 => "TPLink",
    12 => "Tenda",
    2 => "UniFi",
    31 => "Unisat",
    19 => "Wintop",
];
$catTree = [
    1 => [
        1,
        2,
        3,
        4,
        5,
        6
    ],
    2 => [
        1,
        2,
        3,
        10,
        4,
        12,
    ],
    3 => [
        1,
        2,
        3,
        10,
        4,
        12,
        5,
        19,
    ],
    4 => [
        20,
        21,
        22,
        23,
    ],
    5 => [
        24,
        25,
        10,
        19,
        28,
        22,
        30,
    ],
    6 => [
        31,
        22,
        33,
    ],
    7 => [
        34,
        35,
    ],
    8 => [
        4,
    ],
];
$res = [];
foreach ($catTree as $k => $v) {
    $res[$k] = [
        'vendors' => [],
        'alias' => alias($categories[$k]),
        'name' => $categories[$k],
    ];
    foreach ($v as $v2) {
        $res[$k]['vendors'][$v2] = [
            'alias' => alias($vendors[$v2]),
            'name' => $vendors[$v2],
        ];
    }
}
include_once __DIR__ . '/connect.php';
global $link;
$result = mysqli_query($link, "SELECT * FROM tbl_product");
$products = [];
$ver = defined('VER') ? VER : time();
if ($result && mysqli_num_rows($result) > 0) {
    while ($product = mysqli_fetch_assoc($result)) {
        $productId = $product['id'];
        $product['is_new'] = $product['is_new'] == 1;
        $product['is_hot'] = $product['is_hot'] == 1;
        $product['is_feature'] = $product['is_feature'] == 1;
        $product['alias'] = alias($product['name']);
        $product['image1'] = '/img/product/' . $productId . '.png?v=' . $ver;
        $product['image2'] = '/img/product/' . $productId . '.png?v=' . $ver;
        $product['int_price'] = intval($product['price']);
        $product['price'] = $product['int_price'] > 0 ? (number_format($product['int_price'], 0, '', '.') . '₫') : "Liên hệ";
        $product['note1'] = $product['note'];
        $product['note2'] = '';
        $product['c_id'] = $product['category'];
        $product['category'] = $categories[$product['c_id']] ?? "";
        $product['v_id'] = $product['vendor'];
        $product['vendor'] = $vendors[$product['v_id']] ?? "";
        $products[$productId] = $product;
    }
}
mysqli_free_result($result);
return [$res, $categories, $vendors, $products];