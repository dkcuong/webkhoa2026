<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

define('VER', $_SERVER['HTTP_HOST'] == 'ptk.local' ? time() : '2025-06-04-1');
define('FCPATH', __DIR__);

list($catTree, $cats, $vens, $products) = include_once FCPATH . '/data/category.php';
foreach ($products as $k => $v) {
    if (empty($v['name']))
        unset($products[$k]);
}
$config['products'] = $products;
$config['vens'] = $vens;
global $link;
$query = "SELECT * FROM tbl_option";
$result = mysqli_query($link, $query);
$options = [];
while ($row = mysqli_fetch_assoc($result)) {
    $options[$row['code']] = $row['value'];
}
$fullUri = $_SERVER['REQUEST_URI'];
$uri = explode("?", $fullUri)[0];
$segments = explode("/", $uri);
$data = [];
$page = 'homepage';
$segment1 = empty($segments[1]) ? "" : $segments[1];
$segment2 = empty($segments[2]) ? "" : $segments[2];
$segment3 = empty($segments[3]) ? "" : $segments[3];

if ($segment1 == 'danh-muc' && $segment2 != '' && $segment3 != '') {
    $temp = explode("-", $segment3);
    $vendorId = !empty($temp[count($temp) - 1]) ? $temp[count($temp) - 1] : -1;
    $temp = explode("-", $segment2);
    $categoryId = !empty($temp[count($temp) - 1]) ? $temp[count($temp) - 1] : -1;
    if ($categoryId > 0 && $vendorId > 0) {
        $data['categoryId'] = $categoryId;
        $data['categoryName'] = $cats[$categoryId];
        $data['vendorId'] = $vendorId;
        $data['vendorName'] = $vens[$vendorId];
        $page = 'category';
    }
} else if ($segment1 == 'danh-muc' && $segment2 != '') {
    $temp = explode("-", $segment2);
    $categoryId = !empty($temp[count($temp) - 1]) ? $temp[count($temp) - 1] : -1;
    if ($categoryId > 0) {
        $data['categoryId'] = $categoryId;
        $data['categoryName'] = $cats[$categoryId];
        $data['vendorId'] = null;
        $data['vendorName'] = "";
        $page = 'category';
    }
} else if ($segment1 == 'san-pham' && $segment2 != '') {
    $temp = explode("-", $segment2);
    $productId = !empty($temp[count($temp) - 1]) ? $temp[count($temp) - 1] : -1;
    if ($productId > 0) {
        $data['productId'] = $productId;
        $page = 'product';
    }
} else if ($segment1 == 'thuong-hieu' && $segment2 != '') {
    $temp = explode("-", $segment2);
    $vendorId = !empty($temp[count($temp) - 1]) ? $temp[count($temp) - 1] : -1;
    if ($vendorId > 0) {
		$data['segment'] = $segment1;
		$data['value'] = $vendorId;
        $data['key'] = 'v_id';
        $page = 'group';
        $data['title'] = $vens[$vendorId]??'';
    }
} else if ($segment1 == 'gio-hang') {
    session_start();
    $page = 'cart';
} else if ($segment1 == 'hoan-tat-dat-hang') {
    $page = 'success';
} else if (in_array($segment1, ['san-pham-ban-chay', 'san-pham-moi', 'san-pham-dac-trung'])) {
    $page = 'group';
    $data['segment'] = $segment1;
    $data['value'] = 1;
    if ($segment1 == 'san-pham-ban-chay') {
        $data['key'] = 'is_hot';
        $data['title'] = 'Sản phẩm bán chạy';
    } else if ($segment1 == 'san-pham-moi') {
        $data['key'] = 'is_new';
        $data['title'] = 'Sản phẩm mới';
    } else {
        $data['key'] = 'is_feature';
        $data['title'] = 'Sản phẩm đặc trưng';
    }
} else if (in_array($segment1, ['gioi-thieu', 'cau-hoi-thuong-gap'])) {
    $page = 'option';
    $data['segment'] = $segment1;
    if ($segment1 == 'gioi-thieu') {
        $data['title'] = 'Giới thiệu';
        $code = 'about_us';
    } else {
        $data['title'] = 'Câu hỏi thường gặp';
        $code = 'faq';
    }
    $data['content'] = $options[$code] ?? '';
} else if ($segment1 == 'tim-kiem-san-pham') {
    $page = 'search';
}
include_once FCPATH . '/php/' . $page . ".php";
?><!DOCTYPE html>
<html class="no-js" lang="vi">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#fbd707">
    <meta name="format-detection" content="telephone=no">
    <link rel="canonical" href="/">
    <script src="/s/files/1/0091/8509/9831/t/5/assets/vendor.js?v=<?php echo VER; ?>"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" media="all"/>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700,800" rel="stylesheet" type="text/css" media="all">
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800" rel="stylesheet" type="text/css" media="all">
    <link rel="shortcut icon" href="/img/favicon.png?v=<?php echo VER; ?>" type="image/png">
    <title>Phú Thịnh | phuthinhtek.com</title>
    <meta property="og:locale" content="vi_VN"/>
    <meta property="og:type" content="website"/>
    <meta property="og:site_name" content="Phú Thịnh | phuthinhtek.com">
    <meta property="og:title" content="Phú Thịnh | phuthinhtek.com"/>
    <meta property="og:description" content="CÔNG TY TNHH TMDV CÔNG NGHỆ PHÚ THỊNH. ĐC: <?php echo $options['address']; ?>. Hotline: <?php echo $options['phone1']; ?> - <?php echo $options['phone2']; ?>. Email: <?php echo $options['email']; ?>"/>
    <meta property="og:url" content="http://phuthinhtek.com/">
    <meta property="og:image" content="http://phuthinhtek.com/img/share-pic.jpg?v=<?php echo VER; ?>"/>
    <style data-shopify>
        :root {
            --brand-secondary: #fbd707;
            --brand-blue: #009fe9;
            --brand-modify-secondary: rgba(251, 215, 7, 0.3);
            --header-top-bg-color: #009be4;
            --header-top-text-modify-color: rgba(255, 255, 255, 0.8);
            --header-top-text-color: #ffffff;
            --header-bg-color: #009fe9;
            --header-text-modify-color: rgba(255, 255, 255, 0.07);
            --header-text-color: #ffffff;
            --menu-bg-color: #fbd707;
            --menu-text-color: #000000;
            --button-bg-modify-color: rgba(251, 215, 7, 0.9);
            --button-bg-color: #fbd707;
            --button-text-color: #000000;
            --button-bg-hover-color: #009fe9;
            --button-text-hover-color: #ffffff;
            --footer-bg-color: #202020;
            --footer-heading-color: #009fe9;
            --footer-text-modify-color: rgba(168, 168, 168, 0.3);
            --footer-text-color: #a8a8a8;
            --footer-text-hover-color: #fbd707;
            --primary-font: Montserrat;
            --secondary-font: Poppins;
        }
    </style>
    <link href="/s/files/1/0091/8509/9831/t/5/assets/includes.css?v=<?php echo VER; ?>" rel="stylesheet" type="text/css" media="all"/>
    <link href="/s/files/1/0091/8509/9831/t/5/assets/theme.css?v=<?php echo VER; ?>" rel="stylesheet" type="text/css" media="all"/>
    <script>
        window.performance.mark('debut:theme_stylesheet_loaded.start');

        function onLoadStylesheet() {
            performance.mark('debut:theme_stylesheet_loaded.end');
            performance.measure('debut:theme_stylesheet_loaded', 'debut:theme_stylesheet_loaded.start', 'debut:theme_stylesheet_loaded.end');

            var url = "/s/files/1/0091/8509/9831/t/5/assets/theme.css?v=<?php echo VER;?>";
            var link = document.querySelector('link[href="' + url + '"]');
            link.loaded = true;
            link.dispatchEvent(new Event('load'));
        }
    </script>
    <script>
        var theme = {
            breakpoints: {
                medium: 750,
                large: 990,
                widescreen: 1400
            },
            strings: {
                addToCart: "Add To Cart",
                soldOut: "SOLD OUT",
                unavailable: "Unavailable",
                regularPrice: "Regular price",
                salePrice: "translation missing: en.products.product.sale_price",
                sale: "Reduced Price",
                fromLowestPrice: "translation missing: en.products.product.from_lowest_price_html",
                vendor: "vendor",
                showMore: "Show More",
                showLess: "Show Less",
                searchFor: "translation missing: en.general.search.search_for",
                addressError: "Error looking up that address",
                addressNoResults: "No results for that address",
                addressQueryLimit: "You have exceeded the Google API usage limit. Consider upgrading to a \u003ca href=\"https:\/\/developers.google.com\/maps\/premium\/usage-limits\"\u003ePremium Plan\u003c\/a\u003e.",
                authError: "There was a problem authenticating your Google Maps account.",
                newWindow: "translation missing: en.general.accessibility.link_messages.new_window",
                external: "translation missing: en.general.accessibility.link_messages.external",
                newWindowExternal: "translation missing: en.general.accessibility.link_messages.new_window_and_external",
                removeLabel: "Remove",
                update: "translation missing: en.cart.label.update",
                quantity: "Quantity",
                discountedTotal: "translation missing: en.cart.label.discounted_total",
                regularTotal: "translation missing: en.cart.label.regular_total",
                priceColumn: "translation missing: en.cart.label.price_column",
                quantityMinimumMessage: "translation missing: en.products.product.quantity_minimum_message",
                cartError: "translation missing: en.cart.general.cart_error",
                removedItemMessage: "translation missing: en.cart.general.removed_item_html",
                unitPrice: "translation missing: en.products.product.unit_price_label",
                unitPriceSeparator: "translation missing: en.general.accessibility.unit_price_separator",
                oneCartCount: "translation missing: en.cart.popup.cart_count",
                otherCartCount: "translation missing: en.cart.popup.cart_count",
                quantityLabel: "translation missing: en.cart.popup.quantity_label",
                products: "translation missing: en.general.search.products",
                loading: "translation missing: en.general.search.loading",
                number_of_results: "translation missing: en.general.search.number_of_results",
                number_of_results_found: "translation missing: en.general.search.number_of_results_found",
                one_result_found: "translation missing: en.general.search.one_result_found"
            },
            moneyFormat: "${{amount}}",
            moneyFormatWithCurrency: "${{amount}} USD",
            settings: {
                predictiveSearchEnabled: null,
                predictiveSearchShowPrice: null,
                predictiveSearchShowVendor: null
            },
            stylesheet: "/s/files/1/0091/8509/9831/t/5/assets/theme.css?v=<?php echo VER;?>"
        }
        document.documentElement.className = document.documentElement.className.replace('no-js', 'js');
    </script>
    <!--[if (lte IE 9) ]>
    <script src="/s/files/1/0091/8509/9831/t/5/assets/match-media.min.js?v=<?php echo VER;?>" type="text/javascript"></script><![endif]-->
    <script src="/shopifycloud/shopify/assets/themes_support/api.jquery-e94e010e92e659b566dbc436fdfe5242764380e00398907a14955ba301a4749f.js?v=<?php echo VER;?>" type="text/javascript"></script>
    <!--[if (gt IE 9)|!(IE)]><!-->
    <script src="/s/files/1/0091/8509/9831/t/5/assets/quickview.js?v=<?php echo VER; ?>" defer="defer"></script><!--<![endif]-->
    <!--[if (gt IE 9)|!(IE)]><!-->
    <script src="/s/files/1/0091/8509/9831/t/5/assets/theme.js?v=<?php echo VER; ?>" defer="defer"></script><!--<![endif]-->
    <!--[if lte IE 9]>
    <script src="/s/files/1/0091/8509/9831/t/5/assets/theme.js?v=<?php echo VER;?>"></script><![endif]-->
    <!--[if (gt IE 9)|!(IE)]><!-->
    <script src="/s/files/1/0091/8509/9831/t/5/assets/shop.js?v=<?php echo VER; ?>" defer="defer"></script><!--<![endif]-->
    <!--[if lte IE 9]>
    <script src="/s/files/1/0091/8509/9831/t/5/assets/shop.js?v=<?php echo VER;?>"></script><![endif]-->
    <script src="/s/files/1/0091/8509/9831/t/5/assets/cookie.js?v=<?php echo VER; ?>" defer="defer"></script><!--<![endif]-->
    <!--[if lte IE 9]>
    <script src="/s/files/1/0091/8509/9831/t/5/assets/cookie.js?v=<?php echo VER;?>"></script><![endif]-->
    <script>window.performance && window.performance.mark && window.performance.mark('shopify.content_for_header.start');</script>
    <meta id="shopify-digital-wallet" name="shopify-digital-wallet" content="/9185099831/digital_wallets/dialog">
    <script id="shopify-features" type="application/json">{
            "accessToken": "a93957f001a8eb4e3e7b6545cbf6b6c3",
            "betas": [
                "rich-media-storefront-analytics"
            ],
            "domain": "robotic-ishi.myshopify.com",
            "predictiveSearch": true,
            "shopId": 9185099831,
            "smart_payment_buttons_url": "https:\/\/cdn.shopify.com\/shopifycloud\/payment-sheet\/assets\/latest\/spb.en.js",
            "dynamic_checkout_cart_url": "https:\/\/cdn.shopify.com\/shopifycloud\/payment-sheet\/assets\/latest\/dynamic-checkout-cart.en.js",
            "locale": "en"
        }
    </script>
    <script>var Shopify = Shopify || {};
        Shopify.shop = "robotic-ishi.myshopify.com";
        Shopify.locale = "en";
        Shopify.currency = {"active": "USD", "rate": "1.0"};
        Shopify.country = "US";
        Shopify.theme = {"name": "Robotic", "id": 120385896503, "theme_store_id": null, "role": "main"};
        Shopify.theme.handle = "null";
        Shopify.theme.style = {"id": null, "handle": null};
        Shopify.cdnHost = "cdn.shopify.com";
    </script>
    <script type="module">!function (o) {
            (o.Shopify = o.Shopify || {}).modules = !0
        }(window);
    </script>
    <script>!function (o) {
            function n() {
                var o = [];

                function n() {
                    o.push(Array.prototype.slice.apply(arguments))
                }

                return n.q = o, n
            }

            var t = o.Shopify = o.Shopify || {};
            t.loadFeatures = n(), t.autoloadFeatures = n()
        }(window);
    </script>
    <link href="/css/index.css?v=<?php echo VER; ?>" rel="stylesheet" type="text/css" media="all">
    <script src="/js/index.js?v=<?php echo VER; ?>" type="text/javascript"></script>
</head>
<body class="template-index">
<div class="whole-content">
    <a class="in-page-link visually-hidden skip-link" href="#MainContent">Skip to content</a>
    <div id="SearchDrawer" class="search-bar drawer drawer--top">
        <div class="search-bar__table">
            <div class="search-bar__table-cell search-bar__form-wrapper">
                <form class="search search-bar__form" action="/search" method="get" role="search">
                    <button class="search-bar__submit search__submit btn--link" type="submit">
                        <svg aria-hidden="true" focusable="false" role="presentation" class="icon icon-search" viewBox="0 0 37 40">
                            <path d="M35.6 36l-9.8-9.8c4.1-5.4 3.6-13.2-1.3-18.1-5.4-5.4-14.2-5.4-19.7 0-5.4 5.4-5.4 14.2 0 19.7 2.6 2.6 6.1 4.1 9.8 4.1 3 0 5.9-1 8.3-2.8l9.8 9.8c.4.4.9.6 1.4.6s1-.2 1.4-.6c.9-.9.9-2.1.1-2.9zm-20.9-8.2c-2.6 0-5.1-1-7-2.9-3.9-3.9-3.9-10.1 0-14C9.6 9 12.2 8 14.7 8s5.1 1 7 2.9c3.9 3.9 3.9 10.1 0 14-1.9 1.9-4.4 2.9-7 2.9z"/>
                        </svg>
                        <span class="icon__fallback-text">Submit</span>
                    </button>
                    <input class="search__input search-bar__input" type="search" name="q" value="" placeholder="Search our catalog" aria-label="Search our catalog">
                </form>
            </div>
            <div class="search-bar__table-cell text-right">
                <button type="button" class="btn--link search-bar__close js-drawer-close">
                    <svg aria-hidden="true" focusable="false" role="presentation" class="icon icon-close" viewBox="0 0 37 40">
                        <path d="M21.3 23l11-11c.8-.8.8-2 0-2.8-.8-.8-2-.8-2.8 0l-11 11-11-11c-.8-.8-2-.8-2.8 0-.8.8-.8 2 0 2.8l11 11-11 11c-.8.8-.8 2 0 2.8.4.4.9.6 1.4.6s1-.2 1.4-.6l11-11 11 11c.4.4.9.6 1.4.6s1-.2 1.4-.6c.8-.8.8-2 0-2.8l-11-11z"/>
                    </svg>
                    <span class="icon__fallback-text">Close search</span>
                </button>
            </div>
        </div>
    </div>
    <div id="siteloader">
        <div class="loader ishi-round-flip"></div>
    </div>
    <div id="spin-wrapper"></div>
    <div class="main-page">
        <div class="header-nav">
            <div id="shopify-section-header-top" class="shopify-section">
                <div id="header" data-section-id="header-top" data-section-type="header-section">
                    <header class="site-header" role="banner">
                        <div class="nav-header">
                            <div class="page-width">
                                <div class="row">
                                    <div class="hidden-sm-down header-block col-md-6 col-sm-6 col-xs-12">
                                        <div class="header-text">Welcome to Phú Thịnh Store</div>
                                    </div>
                                    <div class="desktop-user-info col-md-6 col-sm-6 col-xs-12">
                                        <div class="checkout">
                                            <span><a class="nav-icon" href="/gio-hang">Xem giỏ hàng</a></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="header-top site-header-inner hidden-lg-down">
                            <div class="page-width">
                                <div class="row">
                                    <div id="_desktop_logo" class="header-logo-section col-md-3 col-sm-12 col-xs-12">
                                        <h1 class="h2 header__logo" itemscope itemtype="http://schema.org/Organization">
                                            <div class="hidden-lg-down">
                                                <a href="/" itemprop="url" class="header__logo-image ">
                                                    <img class="hidden-lg-down" src="/img/logo.png"
                                                         alt="Robotic Sectioned Shopify Theme"
                                                         itemprop="logo" style="max-width: 100%;width: 233px;">
                                                </a>
                                            </div>
                                            <div class="hidden-lg-up">
                                                <a href="/" itemprop="url" class="header__logo-image">
                                                    <img class="hidden-lg-up" src="/img/m-logo.png?v=<?php echo VER; ?>"
                                                         alt="Robotic Sectioned Shopify Theme"
                                                         itemprop="logo" style="max-width: 100%;">
                                                </a>
                                            </div>
                                        </h1>
                                    </div>
                                    <div id="_desktop_search" class="col-md-6 site-header__search hidden-lg-down">
                                        <div class="search-title clearfix collapsed" data-target="#search-container-full" data-toggle="collapse">
														<span class="search-toggle">
															<svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
																<symbol id="search" viewBox="0 0 1200 1200">
																	<title>search</title>
																	<path d="M606.209,578.714L448.198,423.228C489.576,378.272,515,318.817,515,253.393C514.98,113.439,399.704,0,257.493,0
																		C115.282,0,0.006,113.439,0.006,253.393s115.276,253.393,257.487,253.393c61.445,0,117.801-21.253,162.068-56.586
																		l158.624,156.099c7.729,7.614,20.277,7.614,28.006,0C613.938,598.686,613.938,586.328,606.209,578.714z M257.493,467.8
																		c-120.326,0-217.869-95.993-217.869-214.407S137.167,38.986,257.493,38.986c120.327,0,217.869,95.993,217.869,214.407
																		S377.82,467.8,257.493,467.8z"/>
																</symbol>
															</svg>
															<svg class="icon" viewBox="0 0 40 40">
																<use xlink:href="#search" x="20%" y="22%"></use>
															</svg>
														</span>
                                        </div>
                                        <div id="search-container-full" class="search-info collapse">
                                            <form action="/tim-kiem-san-pham" method="get" class="search-header search search--focus" role="search">
                                                <input class="search-header__input search__input"
                                                       type="search"
                                                       name="q"
                                                       placeholder="Nhập sản phẩm cần tìm"
                                                       aria-label="Search our catalog" value="<?php echo $_GET['q'] ?? ''; ?>">
                                                <button class="search-header__submit search__submit btn--link" type="submit">
                                                    <span class="search-logo hidden-lg-up"> <i class="material-icons">search</i> </span>
                                                    <span class="icon__fallback-text hidden-lg-down">TÌM KIẾM</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <div id="_desktop_cart" class="col-md-3 hidden-lg-down">
                                        <div class="cart-display">
                                            <div class="cart-title clearfix collapsed" data-target="#cart-container" data-toggle="collapse">
                                                <div class="site-header__cart expand-more">
																<span class="cart-logo">
																	<div class="hidden-lg-down">
																		<svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
																			<symbol id="cart" viewBox="0 0 900 900">
																				<title>cart</title>
																				<path d="m443.054688 495.171875-38.914063-370.574219c-.816406-7.757812-7.355469-13.648437-15.15625-13.648437h-73.140625v-16.675781c0-51.980469-42.292969-94.273438-94.273438-94.273438-51.984374 0-94.277343 42.292969-94.277343 94.273438v16.675781h-73.140625c-7.800782 0-14.339844 5.890625-15.15625 13.648437l-38.9140628 370.574219c-.4492192 4.292969.9453128 8.578125 3.8320308 11.789063 2.890626 3.207031 7.007813 5.039062 11.324219 5.039062h412.65625c4.320313 0 8.4375-1.832031 11.324219-5.039062 2.894531-3.210938 4.285156-7.496094 3.835938-11.789063zm-285.285157-400.898437c0-35.175782 28.621094-63.796876 63.800781-63.796876 35.175782 0 63.796876 28.621094 63.796876 63.796876v16.675781h-127.597657zm-125.609375 387.25 35.714844-340.097657h59.417969v33.582031c0 8.414063 6.824219 15.238282 15.238281 15.238282s15.238281-6.824219 15.238281-15.238282v-33.582031h127.597657v33.582031c0 8.414063 6.824218 15.238282 15.238281 15.238282 8.414062 0 15.238281-6.824219 15.238281-15.238282v-33.582031h59.417969l35.714843 340.097657zm0 0"/>
																			</symbol>
																		</svg>
																		<svg class="icon" viewBox="0 0 40 40">
																			<use xlink:href="#cart" x="24%" y="17%"></use>
																		</svg>
																	</div>
																	<div class="hidden-lg-up">
																		<svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
																			<symbol id="cart-responsive" viewBox="0 0 510 510">
																				<title>cart-responsive</title>
																				<path d="M306.4,313.2l-24-223.6c-0.4-3.6-3.6-6.4-7.2-6.4h-44.4V69.6c0-38.4-31.2-69.6-69.6-69.6c-38.4,0-69.6,31.2-69.6,69.6
																					v13.6H46c-3.6,0-6.8,2.8-7.2,6.4l-24,223.6c-0.4,2,0.4,4,1.6,5.6c1.2,1.6,3.2,2.4,5.2,2.4h278c2,0,4-0.8,5.2-2.4
																					C306,317.2,306.8,315.2,306.4,313.2z M223.6,123.6c3.6,0,6.4,2.8,6.4,6.4c0,3.6-2.8,6.4-6.4,6.4c-3.6,0-6.4-2.8-6.4-6.4
																					C217.2,126.4,220,123.6,223.6,123.6z M106,69.6c0-30.4,24.8-55.2,55.2-55.2c30.4,0,55.2,24.8,55.2,55.2v13.6H106V69.6z
																					M98.8,123.6c3.6,0,6.4,2.8,6.4,6.4c0,3.6-2.8,6.4-6.4,6.4c-3.6,0-6.4-2.8-6.4-6.4C92.4,126.4,95.2,123.6,98.8,123.6z M30,306.4
																					L52.4,97.2h39.2v13.2c-8,2.8-13.6,10.4-13.6,19.2c0,11.2,9.2,20.4,20.4,20.4c11.2,0,20.4-9.2,20.4-20.4c0-8.8-5.6-16.4-13.6-19.2
																					V97.2h110.4v13.2c-8,2.8-13.6,10.4-13.6,19.2c0,11.2,9.2,20.4,20.4,20.4c11.2,0,20.4-9.2,20.4-20.4c0-8.8-5.6-16.4-13.6-19.2V97.2
																					H270l22.4,209.2H30z"/>
																			</symbol>
																		</svg>
																		<svg class="icon" viewBox="0 0 40 40">
																			<use xlink:href="#cart-responsive" x="13%" y="13%"></use>
																		</svg>
																	</div>
																</span>
                                                    <span class="cart-price text-content">
																<span class="main-title">GIỎ HÀNG</span>
																<span class="cart-qty"><?php echo count($_SESSION['order']['details'] ?? []); ?></span>
																<span class="cart-items hidden-lg-down">Item</span>
																</span>
                                                    </span>
                                                </div>
                                            </div>
                                            <div id="cart-container" class="cart-dropdown-inner cart-dropdown collapse">
                                                <div class="cart-container-inner" data-section-id="header-top" data-section-type="cart-template">
                                                    <div class="product-list"></div>
                                                    <div class="cart__footer">
                                                        <div class="grid">
                                                            <div class="grid__item ">
                                                                <div>
                                                                    <span class="cart__subtotal-title">Subtotal</span>
                                                                    <span class="cart__subtotal"></span>
                                                                </div>
                                                                <div class="cart__shipping">Shipping &amp; taxes calculated at checkout</div>
                                                                <div class="cart-links">
                                                                    <a class="btn checkout-btn" href="/checkout">Checkout</a>
                                                                    <a class="view-cart btn" href="/cart">YOUR CART</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="cart__empty hide">
                                                        <span class="cart--empty-message">Your cart is currently empty.</span>
                                                        <div class="cookie-message">
                                                            <p>Enable cookies to use the shopping cart</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="mobile_top_menu_wrapper" class="hidden-lg-up" style="display:none;">
                            <div id="top_menu_closer" class="hidden-lg-up">
                                <i class="material-icons"></i>
                            </div>
                            <div id="_mobile_top_menu" class="js-top-menu mobile"></div>
                        </div>
                        <div class="mobile-menu-overlay hidden-lg-up"></div>
                        <div class="mobile-navmenu hidden-lg-up">
                            <div class="mobile-width">
                                <div class="page-width">
                                    <div class="row">
                                        <div class="mobile-width-left">
                                            <div id="menu-icon" class="menu-icon hidden-lg-up">
                                                <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                                                    <symbol id="menu" viewBox="0 0 750 750">
                                                        <title>menu</title>
                                                        <path d="M12.03,84.212h360.909c6.641,0,12.03-5.39,12.03-12.03c0-6.641-5.39-12.03-12.03-12.03H12.03
																		C5.39,60.152,0,65.541,0,72.182C0,78.823,5.39,84.212,12.03,84.212z"/>
                                                        <path d="M372.939,180.455H12.03c-6.641,0-12.03,5.39-12.03,12.03s5.39,12.03,12.03,12.03h360.909c6.641,0,12.03-5.39,12.03-12.03
																		S379.58,180.455,372.939,180.455z"/>
                                                        <path d="M372.939,300.758H12.03c-6.641,0-12.03,5.39-12.03,12.03c0,6.641,5.39,12.03,12.03,12.03h360.909
																		c6.641,0,12.03-5.39,12.03-12.03C384.97,306.147,379.58,300.758,372.939,300.758z"/>
                                                    </symbol>
                                                </svg>
                                                <svg class="icon" viewBox="0 0 30 30">
                                                    <use xlink:href="#menu" x="22%" y="25%"></use>
                                                </svg>
                                            </div>
                                            <div id="_mobile_search"></div>
                                        </div>
                                        <div id="_mobile_logo" class="header-logo-section"></div>
                                        <div class="mobile-width-right">
                                            <div id="_mobile_category_menu"></div>
                                            <div id="_mobile_cart"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </header>
                </div>
            </div>
        </div>
        <div class="wrapper-nav hidden-lg-down">
            <div class="navfullwidth">
                <div class="page-width">
                    <div id="shopify-section-Ishi_megamenu" class="shopify-section">
                        <div data-section-id="Ishi_megamenu" data-section-type="megamenu-section" class="megamenu-section hidden-lg-down">
                            <div id="_desktop_top_menu" class="menu js-top-menu hidden-sm-down dropdown js-dropdown open index" role="navigation">
                                <div class="desktop-menu-block expand-more hidden-sm-down" role="button">
                                    <div class="menu-image hidden-lg-down">
                                        <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                                            <symbol id="link_icon" viewBox="0 0 1050 1050">
                                                <title>link_icon</title>
                                                <path d="M0,382.5h153v-51H0V382.5z M0,76.5v51h459v-51H0z M0,255h306v-51H0V255z"/>
                                            </symbol>
                                        </svg>
                                        <svg class="icon" viewBox="0 0 30 30">
                                            <use xlink:href="#link_icon" x="28%" y="30%"></use>
                                        </svg>
                                    </div>
                                    <h2 class="home-title hidden-lg-down">Danh Mục Sản Phẩm</h2>
                                </div>
                                <ul class="top-menu dropdown-menu" id="top-menu">
                                    <?php
                                    foreach ($catTree as $catId => $c) {
                                        $catAlias = $c['alias'];
                                        $catName = $c['name'];
                                        ?>
                                        <li class="category">
													<span class="float-xs-right hidden-lg-up">
													<span data-target="#_n_child-one<?php echo $catId; ?>" data-toggle="collapse" class="navbar-toggler collapse-icons clearfix collapsed">
													<i class="material-icons add">&#xE313;</i>
													<i class="material-icons remove">&#xE316;</i>
													</span>
													</span>
                                            <a href="<?php echo '/danh-muc/' . $catAlias . '-' . $catId; ?>" class="dropdown-item">
                                                <h3 class="title"><?php echo $catName; ?></h3>
                                                <i class="material-icons add hidden-lg-down">&#xE315;</i>
                                            </a>
                                            <div class="popover sub-menu js-sub-menu collapse" id="_n_child-one<?php echo $catId; ?>">
                                                <ul class="top-menu mainmenu-dropdown">
                                                    <li class="sub-category">
                                                        <?php foreach ($c['vendors'] as $vId => $vendor) {
                                                            $vName = $vendor['name'];
                                                            $vAlias = $vendor['alias'];
                                                            ?>
                                                            <a href="<?php echo '/danh-muc/' . $catAlias . '-' . $catId . '/' . $vAlias . '-' . $vId; ?>" class="dropdown-item dropdown-submenu">
                                                                <h3 class="inner-title"><?php echo $vName; ?></h3>
                                                            </a>
                                                        <?php } ?>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                    <?php } ?>
                                    <li class="category">
													<span class="float-xs-right hidden-lg-up">
													</span>
                                        <a href="/gioi-thieu" class="dropdown-item">
                                            <h3 class="title">Giới Thiệu</h3>
                                        </a>
                                    </li>
                                    <li class="category">
													<span class="float-xs-right hidden-lg-up">
													</span>
                                        <a href="/cau-hoi-thuong-gap" class="dropdown-item">
                                            <h3 class="title">Câu hỏi thường gặp</h3>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div id="shopify-section-Ishi_category" class="shopify-section">
                        <div id="_desktop_category_menu" class="ishicategoryblock hidden-lg-down">
                            <div id="ishicategoryblock" class="ishicategoryblock">
                                <div id="ishicategoryblock-carousel" class="ishicategoryblock-carousel-Ishi_category owl-carousel hidden-lg-down">
                                    <div class="ishicategoryblock-container item">
                                        <div class="ishi_categoryblock">
                                            <a href="/danh-muc/Camera-7">
                                                <div class="image-container">
                                                    <img
                                                            src="/img/icon/icon5.png?v=<?php echo VER; ?>"
                                                            data-src=""
                                                            data-widths="[40]"
                                                            data-sizes="auto"
                                                            alt="CAMERA">
                                                </div>
                                                <div class="text-container">
                                                    CAMERA
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="ishicategoryblock-container item">
                                        <div class="ishi_categoryblock">
                                            <a href="/danh-muc/Cap-Quang-va-Phu-Kien-5">
                                                <div class="image-container">
                                                    <img
                                                            src="/img/icon/icon4.png?v=<?php echo VER; ?>"
                                                            data-src=""
                                                            data-widths="[40]"
                                                            data-sizes="auto"
                                                            alt="CABLE">
                                                </div>
                                                <div class="text-container">
                                                    CABLE
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="ishicategoryblock-container item">
                                        <div class="ishi_categoryblock">
                                            <a href="/danh-muc/Thiet-Bi-WiFi-2">
                                                <div class="image-container">
                                                    <img
                                                            src="/img/icon/icon3.png?v=<?php echo VER; ?>"
                                                            data-src=""
                                                            data-widths="[40]"
                                                            data-sizes="auto"
                                                            alt="WIFI">
                                                </div>
                                                <div class="text-container">
                                                    WIFI
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="ishicategoryblock-container item">
                                        <div class="ishi_categoryblock">
                                            <a href="/danh-muc/Switch-Mang-3">
                                                <div class="image-container">
                                                    <img
                                                            src="/img/icon/icon2.png?v=<?php echo VER; ?>"
                                                            data-src=""
                                                            data-widths="[40]"
                                                            data-sizes="auto"
                                                            alt="SWITCH">
                                                </div>
                                                <div class="text-container">
                                                    SWITCH
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="ishicategoryblock-container item">
                                        <div class="ishi_categoryblock">
                                            <a href="/danh-muc/Modem-Router-1">
                                                <div class="image-container">
                                                    <img
                                                            src="/img/icon/icon1.png?v=<?php echo VER; ?>"
                                                            data-src=""
                                                            data-widths="[40]"
                                                            data-sizes="auto"
                                                            alt="MODEM ROUTER">
                                                </div>
                                                <div class="text-container">
                                                    MODEM ROUTER
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div id="ishi-smallcategoryblock" class="hidden-lg-up">
                                    <div class="collapsed category" data-target="#category-container" data-toggle="collapse">
                                        <div class="category-icon expand-more">
                                            <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                                                <symbol id="link_icon" viewBox="0 0 1050 1050">
                                                    <title>link_icon</title>
                                                    <path d="M0,382.5h153v-51H0V382.5z M0,76.5v51h459v-51H0z M0,255h306v-51H0V255z"/>
                                                </symbol>
                                            </svg>
                                            <svg class="icon" viewBox="0 0 30 30">
                                                <use xlink:href="#link_icon" x="28%" y="30%"></use>
                                            </svg>
                                        </div>
                                    </div>
                                    <div id="category-container" class="collapse">
                                        <ul class="ishicategoryblock-container item">
                                            <li class="ishi_categoryblock">
                                                <a href="/ ">
                                                    <div class="category-img">
                                                        <img
                                                                src="/s/files/1/0091/8509/9831/files/1_24x28.png?v=<?php echo VER; ?>"
                                                                data-src=""
                                                                data-widths="[24]"
                                                                data-sizes="auto"
                                                                alt="TELEVISION">
                                                    </div>
                                                    <div class="category-list">
                                                        <h3 class="text-container">
                                                            TELEVISION
                                                        </h3>
                                                    </div>
                                                </a>
                                            </li>
                                            <li class="ishi_categoryblock">
                                                <a href="/ ">
                                                    <div class="category-img">
                                                        <img
                                                                src="/s/files/1/0091/8509/9831/files/2_24x28.png?v=<?php echo VER; ?>"
                                                                data-src=""
                                                                data-widths="[24]"
                                                                data-sizes="auto"
                                                                alt="MOBILES">
                                                    </div>
                                                    <div class="category-list">
                                                        <h3 class="text-container">
                                                            MOBILES
                                                        </h3>
                                                    </div>
                                                </a>
                                            </li>
                                            <li class="ishi_categoryblock">
                                                <a href="/ ">
                                                    <div class="category-img">
                                                        <img
                                                                src="/s/files/1/0091/8509/9831/files/3_24x28.png?v=<?php echo VER; ?>"
                                                                data-src=""
                                                                data-widths="[24]"
                                                                data-sizes="auto"
                                                                alt="HEADPHONES">
                                                    </div>
                                                    <div class="category-list">
                                                        <h3 class="text-container">
                                                            HEADPHONES
                                                        </h3>
                                                    </div>
                                                </a>
                                            </li>
                                            <li class="ishi_categoryblock">
                                                <a href="/ ">
                                                    <div class="category-img">
                                                        <img
                                                                src="/s/files/1/0091/8509/9831/files/4_24x28.png?v=<?php echo VER; ?>"
                                                                data-src=""
                                                                data-widths="[24]"
                                                                data-sizes="auto"
                                                                alt="SMARTWATCH">
                                                    </div>
                                                    <div class="category-list">
                                                        <h3 class="text-container">
                                                            SMARTWATCH
                                                        </h3>
                                                    </div>
                                                </a>
                                            </li>
                                            <li class="ishi_categoryblock">
                                                <a href="/ ">
                                                    <div class="category-img">
                                                        <img
                                                                src="/img/icon1.png"
                                                                data-src=""
                                                                data-widths="[24]"
                                                                data-sizes="auto"
                                                                alt="MODEM ROUTER">
                                                    </div>
                                                    <div class="category-list">
                                                        <h3 class="text-container">
                                                            MODEM ROUTER
                                                        </h3>
                                                    </div>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="ishiheadercontactblock" class="hidden-lg-down">
                            <div class="ishiheadercontactblock">
                                <div class="call-img"><i class="fa fa-envelope" aria-hidden="true"></i></div>
                                <div class="call-num"><?php echo $options['email']; ?></div>
                            </div>
                        </div>
                        <script>
                            jQuery(document).ready(function () {
                                $('.ishicategoryblock-carousel-Ishi_category').owlCarousel({
                                    nav: false,
                                    dots: false,
                                    loop: true,
                                    autoplay: true,
                                    rewind: true,
                                    autoplayTimeout: 4000,
                                    smartSpeed: 2500,
                                    navText: [
                                        '<i class=\'material-icons\'></i>',
                                        '<i class=\'material-icons\'></i>'
                                    ],
                                    responsive: {
                                        0: {
                                            items: 1
                                        },
                                        676: {
                                            items: 1
                                        },
                                        767: {
                                            items: 2
                                        },
                                        991: {
                                            items: 2
                                        },
                                        1200: {
                                            items: 3
                                        },
                                        1300: {
                                            items: 5
                                        }
                                    }
                                });
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-container" id="PageContainer">
            <main class="main-content" id="MainContent" role="main">
                <div class="page-width collection_templete">
                    <div class="row">
                        <div class="normal_main_content col-lg-6 col-md-12 col-sm-12 col-xs-12">
                            <?php page($data, $config); ?>
                        </div>
                        <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 normal-sidebar left_sidebar_content">
                            <div id="shopify-section-Ishi_left_sidebar" class="shopify-section">
                                <div data-section-id="Ishi_left_sidebar" data-section-type="sidebar-section">
                                    <div class="left-column banner">
                                        <div class="left-banner">
                                            <div class="feature-row__item">
                                                <div class="feature-row__image-wrapper js">
                                                    <a class="ishi-customhover-fadeinnormal " href="/">
                                                        <img
                                                                class="feature-row__image lazyload"
                                                                src="/img/banner-left.jpg"
                                                                data-src="/s/files/1/0091/8509/9831/files/Left-Banner_{width}x.png?v=<?php echo VER; ?>"
                                                                data-widths="[282]"
                                                                data-aspectratio="0.7683923705722071"
                                                                data-sizes="auto"
                                                                alt="">
                                                    </a>
                                                </div>
                                                <noscript>
                                                    <img src="/s/files/1/0091/8509/9831/files/Left-Banner_255x331.png?v=<?php echo VER; ?>" alt="" class="feature-row__image"/>
                                                </noscript>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ishitestimonial left-column" style="display:none">
                                        <div class="left-title clearfix hidden-lg-up collapsed" data-target="#testimonial-container" data-toggle="collapse">
                                            <span class="h3 block-heading">OUR CLIENT SAY</span>
                                            <span class="navbar-toggler collapse-icons">
														<i class="material-icons add">&#xE313;</i>
														<i class="material-icons remove">&#xE316;</i>
														</span>
                                        </div>
                                        <div id="testimonial-container" class="left-inner collapse left-dropdown">
                                            <div class="testimonial-background">
                                                <div class="testimonial-width">
                                                    <div class="block-title block-slider hidden-lg-down">
                                                        <div class="title">OUR CLIENT SAY</div>
                                                    </div>
                                                    <div id="ishitestimonials-carousel" class="ishitestimonials-carousel owl-carousel owl-theme">
                                                        <div class="ishitestimonials-container">
                                                            <div class="user-description">
																			<span class="quote">
																				<svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
																					<symbol id="quote" viewBox="0 0 1800 1800">
																						<title>user</title>
																						<path d="M925.036,57.197h-304c-27.6,0-50,22.4-50,50v304c0,27.601,22.4,50,50,50h145.5c-1.9,79.601-20.4,143.3-55.4,191.2
																							c-27.6,37.8-69.399,69.1-125.3,93.8c-25.7,11.3-36.8,41.7-24.8,67.101l36,76c11.6,24.399,40.3,35.1,65.1,24.399
																							c66.2-28.6,122.101-64.8,167.7-108.8c55.601-53.7,93.7-114.3,114.3-181.9c20.601-67.6,30.9-159.8,30.9-276.8v-239
																							C975.036,79.598,952.635,57.197,925.036,57.197z"/>
																						<path d="M106.036,913.497c65.4-28.5,121-64.699,166.9-108.6c56.1-53.7,94.4-114.1,115-181.2c20.6-67.1,30.899-159.6,30.899-277.5
																							v-239c0-27.6-22.399-50-50-50h-304c-27.6,0-50,22.4-50,50v304c0,27.601,22.4,50,50,50h145.5c-1.9,79.601-20.4,143.3-55.4,191.2
																							c-27.6,37.8-69.4,69.1-125.3,93.8c-25.7,11.3-36.8,41.7-24.8,67.101l35.9,75.8C52.336,913.497,81.236,924.298,106.036,913.497z"/>
																					</symbol>
																				</svg>
																				<svg class="icon" viewBox="0 0 40 40">
																					<use xlink:href="#quote" x="22%" y="30%"></use>
																				</svg>
																			</span>
                                                                <p>There are many variations of passages of Lorem Ipsum available, but the majority.</p>
                                                            </div>
                                                            <div class="testimonial-img">
                                                                <img
                                                                        src="/s/files/1/0091/8509/9831/files/1_e973039c-6146-46d9-a211-fa65bd3f80ec_80x80.png?v=<?php echo VER; ?>"
                                                                        data-src="/s/files/1/0091/8509/9831/files/Left-Banner_{width}x.png?v=1562392757"
                                                                        data-widths="[180, 360, 540, 720, 900, 1080, 1296, 1512, 1728, 2048]"
                                                                        data-sizes="auto"
                                                                        alt="">
                                                                <noscript>
                                                                    <p>
                                                                        <img src="/s/files/1/0091/8509/9831/files/1_e973039c-6146-46d9-a211-fa65bd3f80ec_80x80@2x.png?v=<?php echo VER; ?>" alt="" class="feature-row__image"/>
                                                                    </p>
                                                                </noscript>
                                                            </div>
                                                            <div class="user-info">
                                                                <span class="user-name">VICKEY NORTEN</span>
                                                                <span class="user-designation">Web-Developer</span>
                                                            </div>
                                                        </div>
                                                        <div class="ishitestimonials-container">
                                                            <div class="user-description">
																			<span class="quote">
																				<svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
																					<symbol id="quote" viewBox="0 0 1800 1800">
																						<title>user</title>
																						<path d="M925.036,57.197h-304c-27.6,0-50,22.4-50,50v304c0,27.601,22.4,50,50,50h145.5c-1.9,79.601-20.4,143.3-55.4,191.2
																							c-27.6,37.8-69.399,69.1-125.3,93.8c-25.7,11.3-36.8,41.7-24.8,67.101l36,76c11.6,24.399,40.3,35.1,65.1,24.399
																							c66.2-28.6,122.101-64.8,167.7-108.8c55.601-53.7,93.7-114.3,114.3-181.9c20.601-67.6,30.9-159.8,30.9-276.8v-239
																							C975.036,79.598,952.635,57.197,925.036,57.197z"/>
																						<path d="M106.036,913.497c65.4-28.5,121-64.699,166.9-108.6c56.1-53.7,94.4-114.1,115-181.2c20.6-67.1,30.899-159.6,30.899-277.5
																							v-239c0-27.6-22.399-50-50-50h-304c-27.6,0-50,22.4-50,50v304c0,27.601,22.4,50,50,50h145.5c-1.9,79.601-20.4,143.3-55.4,191.2
																							c-27.6,37.8-69.4,69.1-125.3,93.8c-25.7,11.3-36.8,41.7-24.8,67.101l35.9,75.8C52.336,913.497,81.236,924.298,106.036,913.497z"/>
																					</symbol>
																				</svg>
																				<svg class="icon" viewBox="0 0 40 40">
																					<use xlink:href="#quote" x="22%" y="30%"></use>
																				</svg>
																			</span>
                                                                <p>There are many variations of passages of Lorem Ipsum available, but the majority.</p>
                                                            </div>
                                                            <div class="testimonial-img">
                                                                <img
                                                                        src="/s/files/1/0091/8509/9831/files/2_51c41ee2-0f65-458d-a47c-5a112a5820d8_80x80.png?v=<?php echo VER; ?>"
                                                                        data-src="/s/files/1/0091/8509/9831/files/Left-Banner_{width}x.png?v=1562392757"
                                                                        data-widths="[180, 360, 540, 720, 900, 1080, 1296, 1512, 1728, 2048]"
                                                                        data-sizes="auto"
                                                                        alt="">
                                                                <noscript>
                                                                    <p>
                                                                        <img src="/s/files/1/0091/8509/9831/files/2_51c41ee2-0f65-458d-a47c-5a112a5820d8_80x80@2x.png?v=<?php echo VER; ?>" alt="" class="feature-row__image"/>
                                                                    </p>
                                                                </noscript>
                                                            </div>
                                                            <div class="user-info">
                                                                <span class="user-name">VICKEY NORTEN</span>
                                                                <span class="user-designation">Web-Developer</span>
                                                            </div>
                                                        </div>
                                                        <div class="ishitestimonials-container">
                                                            <div class="user-description">
																			<span class="quote">
																				<svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
																					<symbol id="quote" viewBox="0 0 1800 1800">
																						<title>user</title>
																						<path d="M925.036,57.197h-304c-27.6,0-50,22.4-50,50v304c0,27.601,22.4,50,50,50h145.5c-1.9,79.601-20.4,143.3-55.4,191.2
																							c-27.6,37.8-69.399,69.1-125.3,93.8c-25.7,11.3-36.8,41.7-24.8,67.101l36,76c11.6,24.399,40.3,35.1,65.1,24.399
																							c66.2-28.6,122.101-64.8,167.7-108.8c55.601-53.7,93.7-114.3,114.3-181.9c20.601-67.6,30.9-159.8,30.9-276.8v-239
																							C975.036,79.598,952.635,57.197,925.036,57.197z"/>
																						<path d="M106.036,913.497c65.4-28.5,121-64.699,166.9-108.6c56.1-53.7,94.4-114.1,115-181.2c20.6-67.1,30.899-159.6,30.899-277.5
																							v-239c0-27.6-22.399-50-50-50h-304c-27.6,0-50,22.4-50,50v304c0,27.601,22.4,50,50,50h145.5c-1.9,79.601-20.4,143.3-55.4,191.2
																							c-27.6,37.8-69.4,69.1-125.3,93.8c-25.7,11.3-36.8,41.7-24.8,67.101l35.9,75.8C52.336,913.497,81.236,924.298,106.036,913.497z"/>
																					</symbol>
																				</svg>
																				<svg class="icon" viewBox="0 0 40 40">
																					<use xlink:href="#quote" x="22%" y="30%"></use>
																				</svg>
																			</span>
                                                                <p>There are many variations of passages of Lorem Ipsum available, but the majority.</p>
                                                            </div>
                                                            <div class="testimonial-img">
                                                                <img
                                                                        src="/s/files/1/0091/8509/9831/files/3_e25e458a-783e-4720-8b7a-8ea4d56cb5f0_80x80.png?v=<?php echo VER; ?>"
                                                                        data-src="/s/files/1/0091/8509/9831/files/Left-Banner_{width}x.png?v=1562392757"
                                                                        data-widths="[180, 360, 540, 720, 900, 1080, 1296, 1512, 1728, 2048]"
                                                                        data-sizes="auto"
                                                                        alt="">
                                                                <noscript>
                                                                    <p>
                                                                        <img src="/s/files/1/0091/8509/9831/files/3_e25e458a-783e-4720-8b7a-8ea4d56cb5f0_80x80@2x.png?v=<?php echo VER; ?>" alt="" class="feature-row__image"/>
                                                                    </p>
                                                                </noscript>
                                                            </div>
                                                            <div class="user-info">
                                                                <span class="user-name">VICKEY NORTEN</span>
                                                                <span class="user-designation">Web-Developer</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="left-column collection-left">
                                        <div class="left-title clearfix hidden-lg-up" data-target="#left-collection-container" data-toggle="collapse">
                                            <span class="h3 block-heading">SẢN PHẨM MỚI</span>
                                            <span class="navbar-toggler collapse-icons">
														<i class="material-icons add">&#xE313;</i>
														<i class="material-icons remove">&#xE316;</i>
														</span>
                                        </div>
                                        <div id="left-collection-container" class="left-inner collapse in left-dropdown">
                                            <div class="sidebar-collection">
                                                <div class="block-title block-slider hidden-lg-down">
                                                    <a href='/san-pham-moi' class="title">SẢN PHẨM MỚI</a>
                                                </div>
                                                <div class="grid grid--uniform grid--view-items products-display newproductblock">
                                                    <?php foreach ($products as $product) {
                                                        if (!$product['is_new']) {
                                                            continue;
                                                        } ?>
                                                        <div class="col-lg-6 col-md-12 col-sm-6 col-xs-6 item grid__item grid__item--Ishi_left_sidebar">
                                                            <div class="grid-view-item">
                                                                <div class="grid-view-item__link grid-view-item__image-container">
                                                                    <div class="grid-view-item__image-wrapper js">
                                                                        <a href="<?php echo "/san-pham/" . $product['alias'] . "-" . $product['id']; ?>">
                                                                            <div class="image-inner">
                                                                                <div class="reveal">
                                                                                    <img class="grid-view-item__image lazyload  main-img" src="<?php echo $product['image1']; ?>" alt="<?php echo $product['name']; ?>">
                                                                                    <!--<img class="extra-img" src="/s/files/1/0091/8509/9831/products/13_0c8422d2-71b9-4d28-a83c-c5ee0c320996_370x370.png?v=1562392852" alt="The new IPhone Electronic"/>-->
                                                                                </div>
                                                                            </div>
                                                                        </a>
                                                                    </div>
                                                                    <div class="product-description">
                                                                        <div class="product-detail">
                                                                            <a href="<?php echo "/san-pham/" . $product['alias'] . "-" . $product['id']; ?>">
                                                                                <div class="h4 grid-view-item__title"><?php echo $product['name']; ?></div>
                                                                            </a>
                                                                        </div>
                                                                        <div class="grid-view-item__meta">
                                                                            <!--<div class="qv-discountprice regular" style="text-decoration: line-through;">$55.00</div>
                                                                            <span class="visually-hidden">Regular price</span>-->
                                                                            <div class="product-price__price product-price__sale">
                                                                                <span class="qv-regularprice is-bold"> <?php echo $product['price']; ?> </span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                                <div class="view-all">
                                                    <a href="/san-pham-moi" class="view-all-btn btn">
                                                        Xem tất cả <i class="material-icons">navigate_next</i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--<div class="left-bottom-banner">
                                        <div id="ishileftbottombanner" class="ishileftbottombanner-container bannerblock">
                                            <div class="image-container">
                                                <a class="ishi-customhover-fadeinbottom " href="/">
                                                    <img
                                                            src="/s/files/1/0091/8509/9831/files/Offer-banner_282x252.png?v=1562392789"
                                                            data-src="/s/files/1/0091/8509/9831/products/14_fda1e24f-cc4b-4778-8981-046b93c6ed42_{width}x.png?v=1562392788"
                                                            data-widths="[282]"
                                                            data-sizes="auto"
                                                            alt="">
                                                </a>
                                            </div>
                                        </div>
                                    </div>-->
                                    <div class="left-column block_newsletter">
                                        <div class="left-title clearfix hidden-lg-up collapsed" data-target="#newsletter-container" data-toggle="collapse">
                                            <span class="h3 block-heading">NEWSLETTER</span>
                                            <span class="navbar-toggler collapse-icons">
														<i class="material-icons add">&#xE313;</i>
														<i class="material-icons remove">&#xE316;</i>
														</span>
                                        </div>
                                        <div id="newsletter-container" class="left-inner collapse">
                                            <div class="block-title hidden-lg-down">NEWSLETTER</div>
                                            <div id="newsletter">
                                                <div class="newsletter_text">
																<span class="mail-icon">
																	<svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
																		<symbol id="mail" viewBox="0 0 550 550">
																			<title>mail</title>
																			<path d="M506.955,1.314c-3.119-1.78-6.955-1.75-10.045,0.078L313.656,109.756c-4.754,2.811-6.329,8.943-3.518,13.697
																				c2.81,4.753,8.942,6.328,13.697,3.518l131.482-77.749L210.411,303.335L88.603,266.069l158.965-94
																				c4.754-2.812,6.329-8.944,3.518-13.698c-2.81-4.753-8.943-6.33-13.697-3.518L58.91,260.392c-3.41,2.017-5.309,5.856-4.84,9.791
																				s3.216,7.221,7.004,8.38l145.469,44.504L270.72,439.88c0.067,0.121,0.136,0.223,0.207,0.314c1.071,1.786,2.676,3.245,4.678,4.087
																				c1.253,0.527,2.57,0.784,3.878,0.784c2.563,0,5.086-0.986,6.991-2.849l73.794-72.12l138.806,42.466
																				c0.96,0.293,1.945,0.438,2.925,0.438c2.116,0,4.206-0.672,5.948-1.961C510.496,409.153,512,406.17,512,403V10
																				C512,6.409,510.074,3.093,506.955,1.314z M271.265,329.23c-1.158,1.673-1.779,3.659-1.779,5.694v61.171l-43.823-79.765
																				l193.921-201.21L271.265,329.23z M289.486,411.309v-62.867l48.99,14.988L289.486,411.309z M492,389.483l-196.499-60.116
																				L492,45.704V389.483z"/>
																			<path d="M164.423,347.577c-3.906-3.905-10.236-3.905-14.143,0l-93.352,93.352c-3.905,3.905-3.905,10.237,0,14.143
																				C58.882,457.024,61.441,458,64,458s5.118-0.976,7.071-2.929l93.352-93.352C168.328,357.815,168.328,351.483,164.423,347.577z"/>
																			<path d="M40.071,471.928c-3.906-3.903-10.236-3.903-14.142,0.001l-23,23c-3.905,3.905-3.905,10.237,0,14.143
																				C4.882,511.024,7.441,512,10,512s5.118-0.977,7.071-2.929l23-23C43.976,482.166,43.976,475.834,40.071,471.928z"/>
																			<path d="M142.649,494.34c-1.859-1.86-4.439-2.93-7.069-2.93c-2.641,0-5.21,1.07-7.07,2.93c-1.86,1.86-2.93,4.43-2.93,7.07
																				c0,2.63,1.069,5.21,2.93,7.07c1.86,1.86,4.44,2.93,7.07,2.93s5.21-1.07,7.069-2.93c1.86-1.86,2.931-4.44,2.931-7.07
																				C145.58,498.77,144.51,496.2,142.649,494.34z"/>
																			<path d="M217.051,419.935c-3.903-3.905-10.233-3.905-14.142,0l-49.446,49.445c-3.905,3.905-3.905,10.237,0,14.142
																				c1.953,1.953,4.512,2.929,7.071,2.929s5.118-0.977,7.071-2.929l49.446-49.445C220.956,430.172,220.956,423.84,217.051,419.935z"/>
																			<path d="M387.704,416.139c-3.906-3.904-10.236-3.904-14.142,0l-49.58,49.58c-3.905,3.905-3.905,10.237,0,14.143
																				c1.953,1.952,4.512,2.929,7.071,2.929s5.118-0.977,7.071-2.929l49.58-49.58C391.609,426.377,391.609,420.045,387.704,416.139z"/>
																			<path d="M283.5,136.31c-1.86-1.86-4.44-2.93-7.07-2.93s-5.21,1.07-7.07,2.93c-1.859,1.86-2.93,4.44-2.93,7.08
																				c0,2.63,1.07,5.2,2.93,7.06c1.86,1.87,4.44,2.93,7.07,2.93s5.21-1.06,7.07-2.93c1.859-1.86,2.93-4.43,2.93-7.06
																				C286.43,140.75,285.36,138.17,283.5,136.31z"/>
																		</symbol>
																	</svg>
																	<svg class="icon" viewBox="0 0 40 40">
																		<use xlink:href="#mail" x="0%" y="0%"></use>
																	</svg>
																</span>
                                                    <h3 class="title_block">Đăng ký nhận tin</h3>
                                                    <p class="block-newsletter-label">Nhập email của bạn</p>
                                                </div>
                                                <div class="newsletter_form">
                                                    <div class="site-footer__newsletter col-lg-12">
                                                        <form method="post" action="/contact#contact_form" id="contact_form" accept-charset="UTF-8" class="contact-form">
                                                            <input type="hidden" name="form_type" value="customer"/><input type="hidden" name="utf8" value="✓"/>
                                                            <div class="input-group">
                                                                <input type="hidden" name="contact[tags]" value="newsletter">
                                                                <input type="email"
                                                                       name="contact[email]"
                                                                       id="Email"
                                                                       class="input-group__field newsletter__input"
                                                                       value=""
                                                                       placeholder="Nhập email"
                                                                       autocapitalize="off">
                                                                <span class="input-group__btn">
																			<button type="submit" class="btn newsletter__submit" name="commit" id="Subscribe">
																			<span class="newsletter__submit-text--large">ĐĂNG KÝ
																			</span>
																			</button>
																			</span>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="follow-us">
                                                <div id="social-icon-container" class="social-icon-inner">
                                                    <div class="social-media-blocks">
                                                        <div class="social-icon-inner">
                                                            <div class="header-social">
                                                                <ul class="list--inline site-footer__social-icons social-icons">
                                                                    <li class="facebook">
                                                                        <a class="social-icons__link" href="<?php echo $options['facebook']; ?>" target="_blank" rel="nofollow">
                                                                            <i class="fa fa-facebook" aria-hidden="true"></i>
                                                                            <span class="icon__-text">Facebook</span>
                                                                        </a>
                                                                    </li>
                                                                    <li class="tumblr">
                                                                        <a class="zalo-link social-icons__link" href="https://chat.zalo.me/?phone=<?php echo $options['zalo']; ?>" target="_blank">
                                                                            <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAB4AAAAeCAYAAAA7MK6iAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsMAAA7DAcdvqGQAAAVVSURBVEhLvVdrbBRVFP7uPLa77FLYsiCIBqmkYJsgYo1oavwhoQkmiCaWSI34AypqRKkxKok/jSQq4IMEClETAQV+gCSYtDGKQSCB8g4qhQAVBdoubdllu92ZuTOeMzPbbmG7LT74Nmdn7r0z9zvn3nPOPSMwDDiOE6TLHJLqjrSsPHvNKU0YIspjxQGn695R4ty4kNpMzUaSJiFEL48VQkFiIuTJ64/H5dItLTK264KNli4B2xvug0JSFnUw7x4FC8vU+P0xdR11rSIFutwH8iAvMRHypfZ0t1y94oA1dud5wHa7hoZCM86fDHzwiNZRNlpdTl2bSQFvMAc39RCpTpe1G06ZS5b/IpGyCi7KoAhrDlZXqVhSoW+g5qtEbnojHgbMyqRk2ba39hvzVx0bpolDoH6GwIePBnaS0TVKDnkfsW3bIK3Wv3vAqFt5hEhtE8LJ0IivAF1mTdDw5oMjofN6DoG2HonPT9o4eRV4e6agpQ80kGEvKQp7RA4xddZuP2ttWtAo4dgGhEz6Ix4WVwSx9onosEizuG46qNxmoKUb2Fqt4tkp2vNk3GYec+mllNH2tLPmlZ+JlNrCHhgNC8qKsG52yS2RMiK6wAtTVXdOnps5mIvHXGIhlPqVh61YvI+vP2DujihYPzvqeus/QSTgvchzMwftcz23FdM0g50ZZ2nDqRuj08N7D0coSXj78m/R8KtEZwZLmVNRVHXOd+dlLGX5ozkIawLPTRvhtwqjV/pOWAApU4C5mJNXsPr71vzWzpqgI6x71m493YOnd8Vdqd8zMCGd6TLx2LftfqswdhMXc/KslYfa8ms7ZbTq3wFVEwN4bUYEfyZtchaBo+0Glv3YhTWHEzjeYSAtaR/p75293Vh5MAFjkBXwuSqVtOWU/pXK/1BRPy8mRjRcTEpKnQ7erxqFZ3Z1IhZS8MmxHuy7xPEOLPvpGsWvjabWDD49OjAcs2CutHRKlYSJqHTyu2w83b8Fv3eaWLEvgW/mloC2HleI4A1KJtNjmv8EcCFhoZZ8onpSEK2J/NvHXAkD0YLuerTdzB4Y2HjyOq7SUs7c1IZpX1zGovuCmLzxCllrYEyRQo4IvDw9jJrdnfj4SBKLykPue4NBpAzZUbzBiOVaLSxKNY5009qJ2jEoH1tECgCUiFywR7LV7SlarpDu3ltkoE5b090rEVAFRvhO+dkJidf39oeMKhwk6gJxJaSJcxPD/aS5YJ6PDicpjzuu5Rr1aPSiQlfe61hIA+cl/qmK11dM1geJmN/h9o3HKXOFVHGO1Wp+6I78xIyvTxv44UIKJlk0pJBnu+KvDvdJXqoc+FzNTNw4d9LgW80av9iUQNKwkJEShsViU7iQ0InmCt/naadNCwcvDvTuJz2uRoWSdtP8yWqcnWNQ+BUEx2bGFRsZIi8kHcleLN5xHtt/S7jvMsJUYjxFXMyp6LreW0KHT13F4FZPLdEo9mwkMxb2/5HAsUtJ9NCaUjy6qTIraSK8msrgy+Y2PP7VWexoue7P4KGuXAFzMadrCh9V8QxaKraY7gklrGvkWf2eWDXOwV16Cnta07iS8rx9aomOB8YHcedIzfXiTvLmMzTJocsZJLPuzwiNgRMejxjVqacW6vFYEcpUVaWS0UduIQCZps3t8UcI7CA9lJ8tw++4BRRPAgKR/IUAg4g300ADlymOSuopXEqzXiSCHguXUPBSH98PRxTa0PAEOETKc/LczOGSEfosZlDc6WTc/1LsKcKpoYLj5mIvC9Lq9pe3WXCWItzegj4XpMDwPmFolrLR/8EnzI0gBQp+tE2hj7axt/TRBvwN2C3njh8GonYAAAAASUVORK5CYII="/>
                                                                            <span class="icon__-text">Zalo</span>
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 normal-sidebar right_sidebar_content">
                            <div id="shopify-section-Ishi_right_sidebar" class="shopify-section">
                                <div data-section-id="Ishi_right_sidebar" data-section-type="sidebar-section">
                                    <div class="right-column banner">
                                        <div class="right-top-banner">
                                            <div id="ishirighttopbanner1" class="ishirighttopbanner-container1 bannerblock">
                                                <div class="image-container">
                                                    <a class="ishi-customhover-fadeintop " href="/">
                                                        <img
                                                                src="/s/files/1/0091/8509/9831/files/1_e03c78a1-cf51-49ad-8e98-96faa0945463_282x234.png?v=<?php echo VER; ?>"
                                                                data-src=""
                                                                data-widths="[282]"
                                                                data-sizes="auto"
                                                                alt="">
                                                    </a>
                                                </div>
                                            </div>
                                            <div id="ishirighttopbanner2" class="ishirighttopbanner-container2 bannerblock">
                                                <div class="image-container">
                                                    <a class="ishi-customhover-fadeintop " href="/">
                                                        <img
                                                                src="/s/files/1/0091/8509/9831/files/2_7d10644e-1b8e-46f9-a72b-f8f276317e17_282x234.png?v=<?php echo VER; ?>"
                                                                data-src=""
                                                                data-widths="[282]"
                                                                data-sizes="auto"
                                                                alt="">
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="ishiservices" class="right-column">
                                        <div class="right-title clearfix hidden-lg-up collapsed" data-target="#service-container" data-toggle="collapse">
                                            <span class="h3 block-heading">DỊCH VỤ HỖ TRỢ</span>
                                            <span class="navbar-toggler collapse-icons">
														<i class="material-icons add">&#xE313;</i>
														<i class="material-icons remove">&#xE316;</i>
														</span>
                                        </div>
                                        <div id="service-container" class="right-inner collapse right-dropdown">
                                            <div class="block-title hidden-lg-down">DỊCH VỤ HỖ TRỢ</div>
                                            <div class="ishiservices-content">
                                                <div class="service-block" id="services-Ishi_right_sidebar">
                                                    <div class="services">
                                                        <div class="service-bg">
                                                            <a href="/">
                                                                <div class="service-img-outer">
                                                                    <div class="service-img service-hover">
                                                                        <img src="/s/files/1/0091/8509/9831/files/1_db081159-e7f8-42d7-a6f6-fc8a3d0f6f39_small.png?v=<?php echo VER; ?>" alt=""/>
                                                                        <span class="service-img-hover">
																					<img src="/s/files/1/0091/8509/9831/files/11_small.png?v=<?php echo VER; ?>" alt=""/>
																					</span>
                                                                    </div>
                                                                </div>
                                                                <div class="service-text">
                                                                    <div class="service-title">HOTLINE</div>
                                                                    <div class="service-desc">
                                                                        <a href="tel:<?php echo str_replace(" ", "", $options['phone1']); ?>" target="_blank" rel="noopener noreferrer"><?php echo $options['phone1']; ?></a>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="services">
                                                        <div class="service-bg">
                                                            <a href="/">
                                                                <div class="service-img-outer">
                                                                    <div class="service-img service-hover">
                                                                        <img src="/s/files/1/0091/8509/9831/files/5_86c7d030-bd7b-4445-808c-4b08be83781a_small.png?v=<?php echo VER; ?>" alt=""/>
                                                                        <span class="service-img-hover">
																					<img src="/s/files/1/0091/8509/9831/files/9_small.png?v=<?php echo VER; ?>" alt=""/>
																					</span>
                                                                    </div>
                                                                </div>
                                                                <div class="service-text">
                                                                    <div class="service-title">CHAT ZALO HỖ TRỢ</div>
                                                                    <div class="service-desc">
                                                                        <a href="https://chat.zalo.me/?phone=<?php echo $options['zalo']; ?>" class="zalo-link" target="_blank" rel="noopener noreferrer"><?php echo $options['zalo']; ?></a>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="services">
                                                        <div class="service-bg">
                                                            <a href="/">
                                                                <div class="service-img-outer">
                                                                    <div class="service-img service-hover">
                                                                        <img src="/s/files/1/0091/8509/9831/files/7_small.png?v=<?php echo VER; ?>" alt=""/>
                                                                        <span class="service-img-hover">
																					<img src="/s/files/1/0091/8509/9831/files/12_small.png?v=<?php echo VER; ?>" alt=""/>
																					</span>
                                                                    </div>
                                                                </div>
                                                                <div class="service-text">
                                                                    <div class="service-title">KHUYẾN MÃI LỚN</div>
                                                                    <div class="service-desc">Nhiều chương trình khuyến mãi hấp dẫn</div>
                                                                </div>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="right-column banner">
                                        <div class="right-bottom-banner">
                                            <div id="ishirightbottombanner" class="ishirightbottombanner-container bannerblock">
                                                <div class="image-container">
                                                    <a class="ishi-customhover-fadeinrotate3D " href="/">
                                                        <img
                                                                src="/img/banner-right.jpg"
                                                                data-src="/s/files/1/0091/8509/9831/products/8_1b6952bd-02df-43fe-9f89-e41ac6788272_{width}x.png?v=<?php echo VER; ?>"
                                                                data-widths="[282]"
                                                                data-sizes="auto"
                                                                alt="">
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="right-column collection-left">
                                        <div class="right-title clearfix hidden-lg-up" data-target="#right-collection-container" data-toggle="collapse">
                                            <span class="h3 block-heading">SẢN PHẨM BÁN CHẠY</span>
                                            <span class="navbar-toggler collapse-icons">
														<i class="material-icons add">&#xE313;</i>
														<i class="material-icons remove">&#xE316;</i>
														</span>
                                        </div>
                                        <div id="right-collection-container" class="right-inner collapse in right-dropdown">
                                            <div class="sidebar-collection">
                                                <div class="block-title block-slider hidden-lg-down">
                                                    <a class="title" href='/san-pham-ban-chay'>SẢN PHẨM BÁN CHẠY</a>
                                                </div>
                                                <div class="grid grid--uniform grid--view-items products-display bestproductblock">
                                                    <?php foreach ($products as $product) {
                                                        if (!$product['is_hot']) {
                                                            continue;
                                                        } ?>
                                                        <div class="col-lg-6 col-md-12 col-sm-6 col-xs-6 item grid__item grid__item--Ishi_right_sidebar">
                                                            <div class="grid-view-item">
                                                                <div class="grid-view-item__link grid-view-item__image-container">
                                                                    <div class="grid-view-item__image-wrapper js">
                                                                        <a href="<?php echo "/san-pham/" . $product['alias'] . "-" . $product['id']; ?>">
                                                                            <div class="image-inner">
                                                                                <div class="reveal">
                                                                                    <img class="grid-view-item__image lazyload  main-img" src="<?php echo $product['image1']; ?>" alt="<?php echo $product['name']; ?>">
                                                                                    <!--<img class="extra-img" src="/s/files/1/0091/8509/9831/products/13_0c8422d2-71b9-4d28-a83c-c5ee0c320996_370x370.png?v=1562392852" alt="The new IPhone Electronic"/>-->
                                                                                </div>
                                                                            </div>
                                                                        </a>
                                                                    </div>
                                                                    <div class="product-description">
                                                                        <div class="product-detail">
                                                                            <a href="<?php echo "/san-pham/" . $product['alias'] . "-" . $product['id']; ?>">
                                                                                <div class="h4 grid-view-item__title"><?php echo $product['name']; ?></div>
                                                                            </a>
                                                                        </div>
                                                                        <div class="grid-view-item__meta">
                                                                            <!--<div class="qv-discountprice regular" style="text-decoration: line-through;">$55.00</div>
                                                                            <span class="visually-hidden">Regular price</span>-->
                                                                            <div class="product-price__price product-price__sale">
                                                                                <span class="qv-regularprice is-bold"> <?php echo $product['price']; ?> </span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                                <div class="view-all">
                                                    <a href="/san-pham-ban-chay" class="view-all-btn btn">
                                                        Xem tất cả <i class="material-icons">navigate_next</i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <script type="text/javascript">
                                jQuery(document).ready(function () {

                                    jQuery(document).on('click', '.ishispecialdeal .product-single__thumbnails-item', function () {
                                        $(this).parents('.grid-view-item__image-wrapper').find('.product-img .grid-view-item__image').attr('src', $(this).data('large-img'));
                                    });

                                });
                            </script>
                        </div>
                    </div>
                    <div id="shopify-section-featured-blog" class="shopify-section index-section ishi-smartblog-section clearfix">
                        <div class="smartblog">
                            <div class="products_block_inner">
                                <div class="smart-desc">
                                    <div class="section-header">
                                        <h2 class="home-title">BÀI VIẾT</h2>
                                    </div>
                                </div>
                                <div id="smartblog-carousel" class="smartblog-carousel-featured-blog owl-carousel owl-theme">
                                    <div class="item sds_blog_post">
                                        <div class="blog_post">
                                            <div class="article__grid-image-wrapper js news_module_image_holder">
                                                <a href="/blogs/robotic/nostro-expetenda-sit-ex-1">
                                                    <img
                                                            class="article__grid-image lazyload"
                                                            src="/s/files/1/0091/8509/9831/articles/8_502x270.png?v=<?php echo VER; ?>"
                                                            data-src=""
                                                            data-widths="[180, 360, 540, 720, 900, 1080, 1296, 1512, 1728, 2048]"
                                                            data-sizes="auto"
                                                            alt="Nostro Expetenda Sit Ex">
                                                </a>
                                                <span class="blog-hover"></span>
                                            </div>
                                            <noscript>
                                                <a href="/blogs/robotic/nostro-expetenda-sit-ex-1" class="article__grid-image-wrapper">
                                                    <img src="/s/files/1/0091/8509/9831/articles/8_345x345@2x.png?v=<?php echo VER; ?>" alt="Nostro Expetenda Sit Ex" class="article__grid-image"/>
                                                </a>
                                            </noscript>
                                            <div class="article__grid-meta article__grid-meta--has-image blog_content">
                                                <div class="blog_inner">
                                                    <div class="smartbloginfo">
																	<span class="article__date blog_date">
																	<i class="fa fa-calendar" aria-hidden="true"></i>
																	<span class="date">
																	<span class="day_date">06</span>
																	<span class="day_month">Jul</span>
																	<span class="day_year">2019</span>
																	</span>
																	</span>
                                                    </div>
                                                    <h4 class="h3 article__title sds_post_title">
                                                        <a href="/blogs/robotic/nostro-expetenda-sit-ex-1">Nostro Expetenda Sit Ex</a>
                                                    </h4>
                                                    <div class="rte article__grid-excerpt desc">
                                                        Faded short sleeves t-shirt with high neckline. Soft and stretchy material for a comfor...
                                                    </div>
                                                    <a href="/blogs/robotic/nostro-expetenda-sit-ex-1#comments">
																<span class="comment">
																<i class="fa fa-comment" aria-hidden="true"></i>
																0 Comments
																</span>
                                                    </a>
                                                    <ul class="list--inline article__meta-buttons">
                                                        <li>
                                                            <a href="/blogs/robotic/nostro-expetenda-sit-ex-1" class="btn btn--secondary btn--small">
                                                                Read more
                                                            </a>
                                                            <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="item sds_blog_post">
                                        <div class="blog_post">
                                            <div class="article__grid-image-wrapper js news_module_image_holder">
                                                <a href="/blogs/robotic/upon-of-seasons-earth">
                                                    <img
                                                            class="article__grid-image lazyload"
                                                            src="/s/files/1/0091/8509/9831/articles/7_502x270.png?v=<?php echo VER; ?>"
                                                            data-src=""
                                                            data-widths="[180, 360, 540, 720, 900, 1080, 1296, 1512, 1728, 2048]"
                                                            data-sizes="auto"
                                                            alt="Upon Of Seasons Earth">
                                                </a>
                                                <span class="blog-hover"></span>
                                            </div>
                                            <noscript>
                                                <a href="/blogs/robotic/upon-of-seasons-earth" class="article__grid-image-wrapper">
                                                    <img src="/s/files/1/0091/8509/9831/articles/7_345x345@2x.png?v=<?php echo VER; ?>" alt="Upon Of Seasons Earth" class="article__grid-image"/>
                                                </a>
                                            </noscript>
                                            <div class="article__grid-meta article__grid-meta--has-image blog_content">
                                                <div class="blog_inner">
                                                    <div class="smartbloginfo">
																	<span class="article__date blog_date">
																	<i class="fa fa-calendar" aria-hidden="true"></i>
																	<span class="date">
																	<span class="day_date">06</span>
																	<span class="day_month">Jul</span>
																	<span class="day_year">2019</span>
																	</span>
																	</span>
                                                    </div>
                                                    <h4 class="h3 article__title sds_post_title">
                                                        <a href="/blogs/robotic/upon-of-seasons-earth">Upon Of Seasons Earth</a>
                                                    </h4>
                                                    <div class="rte article__grid-excerpt desc">
                                                        Faded short sleeves t-shirt with high neckline. Soft and stretchy material for a comfor...
                                                    </div>
                                                    <a href="/blogs/robotic/upon-of-seasons-earth#comments">
																<span class="comment">
																<i class="fa fa-comment" aria-hidden="true"></i>
																0 Comments
																</span>
                                                    </a>
                                                    <ul class="list--inline article__meta-buttons">
                                                        <li>
                                                            <a href="/blogs/robotic/upon-of-seasons-earth" class="btn btn--secondary btn--small">
                                                                Read more
                                                            </a>
                                                            <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="item sds_blog_post">
                                        <div class="blog_post">
                                            <div class="article__grid-image-wrapper js news_module_image_holder">
                                                <a href="/blogs/robotic/viderer-voluptatum-te-eum">
                                                    <img
                                                            class="article__grid-image lazyload"
                                                            src="/s/files/1/0091/8509/9831/articles/6_502x270.png?v=<?php echo VER; ?>"
                                                            data-src=""
                                                            data-widths="[180, 360, 540, 720, 900, 1080, 1296, 1512, 1728, 2048]"
                                                            data-sizes="auto"
                                                            alt="Viderer Voluptatum Te Eum">
                                                </a>
                                                <span class="blog-hover"></span>
                                            </div>
                                            <noscript>
                                                <a href="/blogs/robotic/viderer-voluptatum-te-eum" class="article__grid-image-wrapper">
                                                    <img src="/s/files/1/0091/8509/9831/articles/6_345x345@2x.png?v=<?php echo VER; ?>" alt="Viderer Voluptatum Te Eum" class="article__grid-image"/>
                                                </a>
                                            </noscript>
                                            <div class="article__grid-meta article__grid-meta--has-image blog_content">
                                                <div class="blog_inner">
                                                    <div class="smartbloginfo">
																	<span class="article__date blog_date">
																	<i class="fa fa-calendar" aria-hidden="true"></i>
																	<span class="date">
																	<span class="day_date">06</span>
																	<span class="day_month">Jul</span>
																	<span class="day_year">2019</span>
																	</span>
																	</span>
                                                    </div>
                                                    <h4 class="h3 article__title sds_post_title">
                                                        <a href="/blogs/robotic/viderer-voluptatum-te-eum">Viderer Voluptatum Te Eum</a>
                                                    </h4>
                                                    <div class="rte article__grid-excerpt desc">
                                                        Faded short sleeves t-shirt with high neckline. Soft and stretchy material for a comfor...
                                                    </div>
                                                    <a href="/blogs/robotic/viderer-voluptatum-te-eum#comments">
																<span class="comment">
																<i class="fa fa-comment" aria-hidden="true"></i>
																0 Comments
																</span>
                                                    </a>
                                                    <ul class="list--inline article__meta-buttons">
                                                        <li>
                                                            <a href="/blogs/robotic/viderer-voluptatum-te-eum" class="btn btn--secondary btn--small">
                                                                Read more
                                                            </a>
                                                            <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="item sds_blog_post">
                                        <div class="blog_post">
                                            <div class="article__grid-image-wrapper js news_module_image_holder">
                                                <a href="/blogs/robotic/nostro-expetenda-sit-ex">
                                                    <img
                                                            class="article__grid-image lazyload"
                                                            src="/s/files/1/0091/8509/9831/articles/5_502x270.png?v=<?php echo VER; ?>"
                                                            data-src=""
                                                            data-widths="[180, 360, 540, 720, 900, 1080, 1296, 1512, 1728, 2048]"
                                                            data-sizes="auto"
                                                            alt="Nostro Expetenda Sit Ex">
                                                </a>
                                                <span class="blog-hover"></span>
                                            </div>
                                            <noscript>
                                                <a href="/blogs/robotic/nostro-expetenda-sit-ex" class="article__grid-image-wrapper">
                                                    <img src="/s/files/1/0091/8509/9831/articles/5_345x345@2x.png?v=<?php echo VER; ?>" alt="Nostro Expetenda Sit Ex" class="article__grid-image"/>
                                                </a>
                                            </noscript>
                                            <div class="article__grid-meta article__grid-meta--has-image blog_content">
                                                <div class="blog_inner">
                                                    <div class="smartbloginfo">
																	<span class="article__date blog_date">
																	<i class="fa fa-calendar" aria-hidden="true"></i>
																	<span class="date">
																	<span class="day_date">06</span>
																	<span class="day_month">Jul</span>
																	<span class="day_year">2019</span>
																	</span>
																	</span>
                                                    </div>
                                                    <h4 class="h3 article__title sds_post_title">
                                                        <a href="/blogs/robotic/nostro-expetenda-sit-ex">Nostro Expetenda Sit Ex</a>
                                                    </h4>
                                                    <div class="rte article__grid-excerpt desc">
                                                        Faded short sleeves t-shirt with high neckline. Soft and stretchy material for a comfor...
                                                    </div>
                                                    <a href="/blogs/robotic/nostro-expetenda-sit-ex#comments">
																<span class="comment">
																<i class="fa fa-comment" aria-hidden="true"></i>
																1 Comment
																</span>
                                                    </a>
                                                    <ul class="list--inline article__meta-buttons">
                                                        <li>
                                                            <a href="/blogs/robotic/nostro-expetenda-sit-ex" class="btn btn--secondary btn--small">
                                                                Read more
                                                            </a>
                                                            <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="item sds_blog_post">
                                        <div class="blog_post">
                                            <div class="article__grid-image-wrapper js news_module_image_holder">
                                                <a href="/blogs/robotic/nostro-expetenda-sit-ex1">
                                                    <img
                                                            class="article__grid-image lazyload"
                                                            src="/s/files/1/0091/8509/9831/articles/4_502x270.png?v=<?php echo VER; ?>"
                                                            data-src=""
                                                            data-widths="[180, 360, 540, 720, 900, 1080, 1296, 1512, 1728, 2048]"
                                                            data-sizes="auto"
                                                            alt="Nostro Expetenda Sit Ex1">
                                                </a>
                                                <span class="blog-hover"></span>
                                            </div>
                                            <noscript>
                                                <a href="/blogs/robotic/nostro-expetenda-sit-ex1" class="article__grid-image-wrapper">
                                                    <img src="/s/files/1/0091/8509/9831/articles/4_345x345@2x.png?v=<?php echo VER; ?>" alt="Nostro Expetenda Sit Ex1" class="article__grid-image"/>
                                                </a>
                                            </noscript>
                                            <div class="article__grid-meta article__grid-meta--has-image blog_content">
                                                <div class="blog_inner">
                                                    <div class="smartbloginfo">
																	<span class="article__date blog_date">
																	<i class="fa fa-calendar" aria-hidden="true"></i>
																	<span class="date">
																	<span class="day_date">06</span>
																	<span class="day_month">Jul</span>
																	<span class="day_year">2019</span>
																	</span>
																	</span>
                                                    </div>
                                                    <h4 class="h3 article__title sds_post_title">
                                                        <a href="/blogs/robotic/nostro-expetenda-sit-ex1">Nostro Expetenda Sit Ex1</a>
                                                    </h4>
                                                    <div class="rte article__grid-excerpt desc">
                                                        Faded short sleeves t-shirt with high neckline. Soft and stretchy material for a comfor...
                                                    </div>
                                                    <a href="/blogs/robotic/nostro-expetenda-sit-ex1#comments">
																<span class="comment">
																<i class="fa fa-comment" aria-hidden="true"></i>
																2 Comments
																</span>
                                                    </a>
                                                    <ul class="list--inline article__meta-buttons">
                                                        <li>
                                                            <a href="/blogs/robotic/nostro-expetenda-sit-ex1" class="btn btn--secondary btn--small">
                                                                Read more
                                                            </a>
                                                            <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="item sds_blog_post">
                                        <div class="blog_post">
                                            <div class="article__grid-image-wrapper js news_module_image_holder">
                                                <a href="/blogs/robotic/lorem-ipsum-dolor-sit-amet">
                                                    <img
                                                            class="article__grid-image lazyload"
                                                            src="/s/files/1/0091/8509/9831/articles/3_502x270.png?v=<?php echo VER; ?>"
                                                            data-src=""
                                                            data-widths="[180, 360, 540, 720, 900, 1080, 1296, 1512, 1728, 2048]"
                                                            data-sizes="auto"
                                                            alt="Lorem Ipsum Dolor Sit Amet">
                                                </a>
                                                <span class="blog-hover"></span>
                                            </div>
                                            <noscript>
                                                <a href="/blogs/robotic/lorem-ipsum-dolor-sit-amet" class="article__grid-image-wrapper">
                                                    <img src="/s/files/1/0091/8509/9831/articles/3_345x345@2x.png?v=<?php echo VER; ?>" alt="Lorem Ipsum Dolor Sit Amet" class="article__grid-image"/>
                                                </a>
                                            </noscript>
                                            <div class="article__grid-meta article__grid-meta--has-image blog_content">
                                                <div class="blog_inner">
                                                    <div class="smartbloginfo">
																	<span class="article__date blog_date">
																	<i class="fa fa-calendar" aria-hidden="true"></i>
																	<span class="date">
																	<span class="day_date">06</span>
																	<span class="day_month">Jul</span>
																	<span class="day_year">2019</span>
																	</span>
																	</span>
                                                    </div>
                                                    <h4 class="h3 article__title sds_post_title">
                                                        <a href="/blogs/robotic/lorem-ipsum-dolor-sit-amet">Lorem Ipsum Dolor Sit Amet</a>
                                                    </h4>
                                                    <div class="rte article__grid-excerpt desc">
                                                        Faded short sleeves t-shirt with high neckline. Soft and stretchy material for a comfor...
                                                    </div>
                                                    <a href="/blogs/robotic/lorem-ipsum-dolor-sit-amet#comments">
																<span class="comment">
																<i class="fa fa-comment" aria-hidden="true"></i>
																0 Comments
																</span>
                                                    </a>
                                                    <ul class="list--inline article__meta-buttons">
                                                        <li>
                                                            <a href="/blogs/robotic/lorem-ipsum-dolor-sit-amet" class="btn btn--secondary btn--small">
                                                                Read more
                                                            </a>
                                                            <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <script>
                            jQuery(document).ready(function () {
                                $('.smartblog-carousel-featured-blog').owlCarousel({
                                    dots: false,
                                    nav: true,
                                    navText: [
                                        '<i class=\'material-icons\'></i>',
                                        '<i class=\'material-icons\'></i>'
                                    ],
                                    autoplay: false,
                                    autoplayTimeout: 5000,
                                    margin: 30,
                                    autoplayHoverPause: false,
                                    loop: false,
                                    rewind: true,
                                    responsive: {
                                        0: {
                                            items: 1
                                        },
                                        543: {
                                            items: 1
                                        },
                                        768: {
                                            items: 2
                                        },
                                        991: {
                                            items: 2
                                        },
                                        1200: {
                                            items: 3
                                        }
                                    }
                                });
                            });
                        </script>
                    </div>
                </div>
        </div>
        </main>
        <div id="shopify-section-footer" class="shopify-section">
            <footer class="site-footer">
                <div class="parallax-image" style="background-image: url(/img/footer-bg.png?v=<?php echo VER; ?>);">
                    <div class="footer-before">
                        <div class="footer-content page-width">
                            <div class="row">
                            </div>
                        </div>
                    </div>
                    <div class="footer-container">
                        <div class="page-width">
                            <div class="row">
                                <div class="footer-content store-info-block col-md-3 footer-block">
                                    <div id="ishistoreinfo-container" class="ishistoreinfo-inner">
                                        <div class="store-img">
                                            <div class="feature-row__item">
                                                <div class="feature-row__image-wrapper js">
                                                    <div class="img-block">
                                                        <a href="/">
                                                            <img
                                                                    class="feature-row__image lazyload"
                                                                    src="/img/logo.png?v=<?php echo VER; ?>"
                                                                    data-src=""
                                                                    data-widths="[180, 233, 540, 720, 900, 1080, 1296, 1512, 1728, 2048]"
                                                                    data-aspectratio="4.957446808510638"
                                                                    data-sizes="auto"
                                                                    alt="" style="height: 51px;margin-top: -6px;">
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="footer-title clearfix hidden-lg-up collapsed" data-target="#contact-info-container" data-toggle="collapse">
                                            <span class="h3 block-heading">STORE INFORMATION</span>
                                            <span class="navbar-toggler collapse-icons">
														<i class="material-icons add">&#xE313;</i>
														<i class="material-icons remove">&#xE316;</i>
														</span>
                                        </div>
                                        <div id="contact-info-container" class="collapse footer-dropdown">
                                            <ul class="site-footer__linklist contact-info-inner">
                                                <li class="site-footer__linklist-item shop-address col-md-12 col-sm-12 col-xs-12">
                                                    <i class="fa fa-map-marker" aria-hidden="true"></i>
                                                    <div class="content">
                                                        <p><?php echo nl2br($options['address']); ?></p>
                                                    </div>
                                                </li>
                                                <li class="site-footer__linklist-item shop-contact col-md-12 col-sm-12 col-xs-12">
                                                    <i class="fa fa-phone" aria-hidden="true"></i>
                                                    <div class="content">
                                                        <a href="/">
                                                            <?php echo $options['phone1']; ?> - <?php echo $options['phone2']; ?>
                                                        </a>
                                                    </div>
                                                </li>
                                                <li class="site-footer__linklist-item shop-email col-md-12 col-sm-12 col-xs-12">
                                                    <i class="fa fa-envelope" aria-hidden="true"></i>
                                                    <div class="content">
                                                        <a href="mailto:<?php echo $options['email']; ?>">
                                                            <?php echo $options['email']; ?>
                                                        </a>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="bottom-link-list footer-information col-md-3 footer-block">
                                    <div class="footer-title clearfix hidden-lg-up collapsed" data-target="#product-info-container" data-toggle="collapse">
                                        <span class="h3 block-heading">PRODUCTS</span>
                                        <span class="navbar-toggler collapse-icons">
													<i class="material-icons add">&#xE313;</i>
													<i class="material-icons remove">&#xE316;</i>
													</span>
                                    </div>
                                    <div id="product-info-container" class="product-info-inner collapse footer-dropdown">
                                        <h2 class="footer-heading hidden-lg-down">SẢN PHẨM</h2>
                                        <ul class="site-footer__linklist">
                                            <?php
                                            foreach ($catTree as $catId => $c) {
                                                $catAlias = $c['alias'];
                                                $catName = $c['name'];
                                                ?>
                                                <li class="site-footer__linklist-item">
                                                    <a href="<?php echo '/danh-muc/' . $catAlias . '-' . $catId; ?>"><?php echo $catName; ?></a>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-link-list col-md-3 footer-block">
                                    <div class="footer-title clearfix hidden-lg-up collapsed" data-target="#policies-info-container" data-toggle="collapse">
                                        <span class="h3 block-heading">OUR COMPANY</span>
                                        <span class="navbar-toggler collapse-icons">
													<i class="material-icons add">&#xE313;</i>
													<i class="material-icons remove">&#xE316;</i>
													</span>
                                    </div>
                                    <div id="policies-info-container" class="policies-info-inner collapse footer-dropdown">
                                        <h2 class="footer-heading hidden-lg-down">VỀ CHÚNG TÔI</h2>
                                        <ul class="site-footer__linklist">
                                            <li class="site-footer__linklist-item">
                                                <a href="/gioi-thieu">Giới thiệu</a>
                                            </li>
                                            <li class="site-footer__linklist-item">
                                                <a href="/cau-hoi-thuong-gap">Câu hỏi thường gặp</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div id="ishigalleryblocks" class="col-md-3">
                                    <div id="gallery-container" class="footer-dropdown">
                                        <h2 class="footer-heading hidden-lg-down">THƯ VIỆN HÌNH ẢNH</h2>
                                        <div class="gallery-content">
                                            <div class="gallery-block">
                                                <div id="ishigalleryblocks-carousel" class="gallery-item">
                                                    <div class="ishigalleryblocks-container col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="image-container galley-image">
                                                            <a href="/s/files/1/0091/8509/9831/files/1_3a16e36f-1c3e-4a4e-82dd-f9bbb925de6f_500x500.png?v=<?php echo VER; ?>">
                                                                <img src="/s/files/1/0091/8509/9831/files/1_3a16e36f-1c3e-4a4e-82dd-f9bbb925de6f_500x500.png?v=<?php echo VER; ?>" alt="" class="gallery-bar__image"/>
                                                                <div class="imageoverlay"></div>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="ishigalleryblocks-container col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="image-container galley-image">
                                                            <a href="/s/files/1/0091/8509/9831/files/2_f1723d13-3869-4af5-8c00-1681e97c7d32_500x500.png?v=<?php echo VER; ?>">
                                                                <img src="/s/files/1/0091/8509/9831/files/2_f1723d13-3869-4af5-8c00-1681e97c7d32_500x500.png?v=<?php echo VER; ?>" alt="" class="gallery-bar__image"/>
                                                                <div class="imageoverlay"></div>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="ishigalleryblocks-container col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="image-container galley-image">
                                                            <a href="/s/files/1/0091/8509/9831/files/3_71fdbb5c-c3b8-4550-ad14-d5b2cadb4a1a_500x500.png?v=<?php echo VER; ?>">
                                                                <img src="/s/files/1/0091/8509/9831/files/3_71fdbb5c-c3b8-4550-ad14-d5b2cadb4a1a_500x500.png?v=<?php echo VER; ?>" alt="" class="gallery-bar__image"/>
                                                                <div class="imageoverlay"></div>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="ishigalleryblocks-container col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="image-container galley-image">
                                                            <a href="/s/files/1/0091/8509/9831/files/4_43ffc7c8-1b92-49bc-b099-0349d2bf4fc6_500x500.png?v=<?php echo VER; ?>">
                                                                <img src="/s/files/1/0091/8509/9831/files/4_43ffc7c8-1b92-49bc-b099-0349d2bf4fc6_500x500.png?v=<?php echo VER; ?>" alt="" class="gallery-bar__image"/>
                                                                <div class="imageoverlay"></div>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="ishigalleryblocks-container col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="image-container galley-image">
                                                            <a href="/s/files/1/0091/8509/9831/files/5_4d7675b6-cd2d-4a33-8b3a-f03584876450_500x500.png?v=<?php echo VER; ?>">
                                                                <img src="/s/files/1/0091/8509/9831/files/5_4d7675b6-cd2d-4a33-8b3a-f03584876450_500x500.png?v=<?php echo VER; ?>" alt="" class="gallery-bar__image"/>
                                                                <div class="imageoverlay"></div>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="ishigalleryblocks-container col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="image-container galley-image">
                                                            <a href="/s/files/1/0091/8509/9831/files/6_500x500.png?v=<?php echo VER; ?>">
                                                                <img src="/s/files/1/0091/8509/9831/files/6_500x500.png?v=<?php echo VER; ?>" alt="" class="gallery-bar__image"/>
                                                                <div class="imageoverlay"></div>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <noscript>
                                    <div class="hero hero-- hero__overlay" style="background-image: url('//cdn.shopify.com/s/files/1/0091/8509/9831/files/footer-logo_2048x.png?v=<?php echo VER; ?>');"></div>
                                </noscript>
                            </div>
                        </div>
                    </div>
                    <div class="footer-bottom">
                        <div class="page-width">
                            <div class="row">
                                <div class="footer-bottom-left col-lg-6 col-md-6 col-sm-12">
                                    <div id="footer-bottom-link" class="footer-bottom-link-inner">
                                        <ul class="site-footer__linklist">
                                            <li class="site-footer__linklist-item">
                                                <a href="/san-pham-dac-trung">Sản phẩm đặc trưng</a>
                                            </li>
                                            <li class="site-footer__linklist-item">
                                                <a href="/san-pham-moi">Sản phẩm mới</a>
                                            </li>
                                            <li class="site-footer__linklist-item">
                                                <a href="/san-pham-ban-chay">Sản phẩm bán chạy</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="site-footer__copyright--bottom">
                                        <small class="site-footer__copyright-content">
                                            <p>© 2021, phuthinhtek.com</p>
                                        </small>
                                    </div>
                                </div>
                                <div class="footer-bottom-right col-lg-6 col-md-6 col-sm-12">
                                    <div class="payment-icons">
                                        <div class="logo-bar">
                                            <div class="logo-bar__item">
                                                <div class="logo-bar__link">
                                                    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                                                        <symbol id="visa" viewBox="75 75 360 360">
                                                            <title>visa</title>
                                                            <path style="fill:#FFFFFF;" d="M512,402.281c0,16.716-13.55,30.267-30.265,30.267H30.265C13.55,432.549,0,418.997,0,402.281V109.717
																			c0-16.716,13.55-30.266,30.265-30.266h451.47c16.716,0,30.265,13.551,30.265,30.266V402.281L512,402.281z"/>
                                                            <path style="fill:#F79F1A;" d="M113.64,258.035l-12.022-57.671c-2.055-7.953-8.035-10.319-15.507-10.632H30.993l-0.491,2.635
																			C73.431,202.774,101.836,227.88,113.64,258.035z"/>
                                                            <g>
                                                                <polygon style="fill:#059BBF;" points="241.354,190.892 205.741,190.892 183.499,321.419 219.053,321.419 	"/>
                                                                <path style="fill:#059BBF;" d="M135.345,321.288l56.01-130.307h-37.691l-34.843,89.028l-3.719-13.442
																				c-6.83-16.171-26.35-39.446-49.266-54.098l31.85,108.863L135.345,321.288z"/>
                                                                <path style="fill:#059BBF;" d="M342.931,278.75c0.132-14.819-9.383-26.122-29.887-35.458c-12.461-6.03-20.056-10.051-19.965-16.17
																				c0-5.406,6.432-11.213,20.368-11.213c11.661-0.179,20.057,2.367,26.624,5.003l3.218,1.475l4.826-28.277
																				c-7.059-2.637-18.094-5.451-31.895-5.451c-35.157,0-59.904,17.691-60.128,43.064c-0.224,18.763,17.692,29.216,31.181,35.469
																				c13.847,6.374,18.493,10.453,18.404,16.171c-0.089,8.743-11.035,12.73-21.264,12.73c-14.25,0-21.8-1.965-33.509-6.843l-4.55-2.09
																				l-4.998,29.249c8.303,3.629,23.668,6.801,39.618,6.933C318.361,323.342,342.663,305.876,342.931,278.75z"/>
                                                                <path style="fill:#059BBF;" d="M385.233,301.855c4.065,0,40.382,0.045,45.566,0.045c1.072,4.545,4.333,19.565,4.333,19.565h33.011
																				L439.33,191.027h-27.472c-8.533,0-14.874,2.323-18.628,10.809l-52.845,119.629h37.392
																				C377.774,321.465,383.848,305.386,385.233,301.855z M409.622,238.645c-0.176,0.357,2.95-7.549,4.737-12.463l2.411,11.256
																				c0,0,6.792,31.182,8.22,37.704h-29.528C398.411,267.638,409.622,238.645,409.622,238.645z"/>
                                                                <path style="fill:#059BBF;" d="M481.735,79.451H30.265C13.55,79.451,0,93.001,0,109.717v31.412h512v-31.412
																				C512,93.001,498.451,79.451,481.735,79.451z"/>
                                                            </g>
                                                            <path style="fill:#F79F1A;" d="M481.735,432.549H30.265C13.55,432.549,0,418.998,0,402.283v-31.412h512v31.412
																			C512,418.998,498.451,432.549,481.735,432.549z"/>
                                                            <path style="opacity:0.15;fill:#202121;enable-background:new    ;" d="M21.517,402.281V109.717
																			c0-16.716,13.551-30.266,30.267-30.266h-21.52C13.55,79.451,0,93.001,0,109.717v292.565c0,16.716,13.55,30.267,30.265,30.267h21.52C35.069,432.549,21.517,418.997,21.517,402.281z"/>
                                                        </symbol>
                                                    </svg>
                                                    <svg class="icon" viewBox="0 0 44 33">
                                                        <use xlink:href="#visa" x="0%" y="0%"></use>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="logo-bar__item">
                                                <div class="logo-bar__link">
                                                    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                                                        <symbol id="paypal" viewBox="75 75 400 400">
                                                            <title>paypal</title>
                                                            <path style="fill:#32A6CE;" d="M381.6,200.4c-12,0-21.6,3.2-29.6,4.8l-2.4,18.4c4-1.6,15.2-4.8,24.8-5.6c9.6,0,15.2,1.6,13.6,10.4
																			c-28.8,0-48,5.6-52,24.8c-5.6,32,29.6,32.8,43.2,18.4l-1.6,8.8h25.6l11.2-52C418.4,206.8,399.2,199.6,381.6,200.4z M383.2,254
																			c-1.6,6.4-7.2,8.8-13.6,9.6c-5.6,0-10.4-3.2-7.2-9.6c3.2-4.8,10.4-4.8,16-4.8c1.6,0,4,0,6.4,0C384,248.4,383.2,251.6,383.2,254z"/>
                                                            <path style="fill:#1A80AD;" d="M349.6,223.6c4-1.6,15.2-4.8,24.8-5.6c9.6,0,15.2,1.6,13.6,10.4c-28.8,0-48,5.6-52,24.8
																			c-5.6,32,29.6,32.8,43.2,18.4l-1.6,8.8h25.6l11.2-52c4.8-21.6-15.2-27.2-32.8-27.2 M383.2,254c-1.6,6.4-7.2,8.8-13.6,9.6
																			c-5.6,0-10.4-3.2-7.2-9.6c3.2-4.8,10.4-4.8,16-4.8c1.6,0,4,0,6.4,0C384,248.4,383.2,251.6,383.2,254z"/>
                                                            <polygon style="fill:#32A6CE;" points="436,176.4 415.2,280.4 440.8,280.4 462.4,176.4 "/>
                                                            <polygon style="fill:#1A80AD;" points="454.4,176.4 415.2,280.4 440.8,280.4 462.4,176.4 436,176.4 436,176.4 "/>
                                                            <path style="fill:#32A6CE;" d="M316.8,176.4h-47.2l-20.8,104h28l7.2-32h20c19.2,0,35.2-11.2,39.2-31.2
																			C347.2,194,330.4,176.4,316.8,176.4z M316,212.4c-1.6,7.2-8.8,12-16,12h-12.8l5.6-24h13.6C313.6,200.4,317.6,205.2,316,212.4z"/>
                                                            <path style="fill:#1A80AD;" d="M316.8,176.4h-32l-36.8,104h28l7.2-32h20c19.2,0,35.2-11.2,39.2-31.2
																			C347.2,194,330.4,176.4,316.8,176.4z M316,212.4c-1.6,7.2-8.8,12-16,12h-12.8l5.6-24h13.6C313.6,200.4,317.6,205.2,316,212.4z"/>
                                                            <path style="fill:#21789E;" d="M132,200.4c-12,0-21.6,3.2-28.8,4.8l-2.4,18.4c3.2-1.6,15.2-4.8,24.8-5.6c9.6,0,15.2,1.6,13.6,10.4
																			c-28,0-47.2,5.6-51.2,24.8c-5.6,32,28.8,32.8,42.4,18.4l-1.6,8.8h25.6l11.2-52C169.6,206.8,149.6,199.6,132,200.4z M134.4,254
																			c-1.6,6.4-7.2,8.8-13.6,9.6c-5.6,0-10.4-3.2-6.4-9.6c3.2-4.8,10.4-4.8,15.2-4.8c2.4,0,4,0,6.4,0C135.2,248.4,134.4,251.6,134.4,254z
																			"/>
                                                            <path style="fill:#1A5B80;" d="M101.6,223.6c3.2-1.6,15.2-4.8,24.8-5.6c9.6,0,15.2,1.6,13.6,10.4c-28,0-47.2,5.6-51.2,24.8
																			c-5.6,32,28.8,32.8,42.4,18.4l-2.4,8.8h25.6l11.2-52c4.8-21.6-15.2-27.2-32.8-27.2 M134.4,254c-1.6,6.4-7.2,8.8-13.6,9.6
																			c-5.6,0-10.4-3.2-6.4-9.6c3.2-4.8,10.4-4.8,15.2-4.8c2.4,0,4,0,6.4,0C135.2,248.4,134.4,251.6,134.4,254z"/>
                                                            <polygon style="fill:#21789E;" points="176,200.4 201.6,200.4 205.6,245.2 231.2,200.4 257.6,200.4 196.8,312.4 168,312.4
																			186.4,278.8 "/>
                                                            <polyline style="fill:#1A5B80;" points="201.6,202 205.6,246 231.2,200.4 257.6,200.4 196.8,312.4 168,312.4 186.4,279.6 "/>
                                                            <path style="fill:#21789E;" d="M68.8,176.4h-48L0,280.4h28l7.2-32h20c19.2,0,35.2-11.2,39.2-31.2C99.2,194,82.4,176.4,68.8,176.4z
																			M68,212.4c-1.6,7.2-8.8,12-16,12H39.2l5.6-24h13.6C65.6,200.4,69.6,205.2,68,212.4z"/>
                                                            <path style="fill:#1A5B80;" d="M68.8,176.4H47.2L0,280.4h28l7.2-32h20c19.2,0,35.2-11.2,39.2-31.2C99.2,194,82.4,176.4,68.8,176.4z
																			M68,212.4c-1.6,7.2-8.8,12-16,12H39.2l5.6-24h13.6C65.6,200.4,69.6,205.2,68,212.4z"/>
                                                            <g>
                                                                <path style="fill:#06435E;" d="M127.2,228.4c-21.6,1.6-36,8-39.2,24c-5.6,32,28.8,32.8,42.4,18.4l-1.6,9.6h25.6l4-19.2L127.2,228.4
																				z M134.4,254c-1.6,6.4-7.2,8.8-13.6,9.6c-5.6,0-10.4-3.2-6.4-9.6c3.2-4.8,10.4-4.8,15.2-4.8c2.4,0,4,0,6.4,0
																				C135.2,248.4,134.4,251.6,134.4,254z"/>
                                                                <polygon style="fill:#06435E;" points="207.2,244.4 205.6,246.8 222.4,262.8 257.6,200.4 231.2,200.4 	"/>
                                                                <polygon style="fill:#06435E;" points="28,280.4 35.2,248.4 2.4,280.4 	"/>
                                                            </g>
                                                            <g>
                                                                <polygon style="fill:#2273AA;" points="276,280.4 283.2,246.8 283.2,247.6 250.4,280.4 	"/>
                                                                <path style="fill:#2273AA;" d="M376,228.4c-21.6,1.6-36,8-39.2,24c-5.6,32,29.6,32.8,43.2,18.4l-2.4,9.6h25.6l4-19.2L376,228.4z
																				M383.2,254c-1.6,6.4-7.2,8.8-13.6,9.6c-5.6,0-10.4-3.2-7.2-9.6c3.2-4.8,10.4-4.8,16-4.8c1.6,0,4,0,6.4,0
																				C384,248.4,383.2,251.6,383.2,254z"/>
                                                                <polygon style="fill:#2273AA;" points="433.6,233.2 415.2,280.4 440.8,280.4 448,248.4 	"/>
                                                            </g>
                                                            <g>
                                                                <path style="fill:#32A6CE;" d="M468,193.2V182h-4v-1.6h10.4v1.6h-4v11.2H468z"/>
                                                                <path style="fill:#32A6CE;" d="M476,193.2v-12.8h2.4l3.2,8.8c0,0.8,0.8,1.6,0.8,1.6c0-0.8,0-0.8,0.8-2.4l3.2-8.8h2.4v12.8h-1.6
																			v-11.2l-4,11.2h-2.4l-4-11.2v11.2H476V193.2z"/>
                                                        </symbol>
                                                    </svg>
                                                    <svg class="icon" viewBox="0 0 44 33">
                                                        <use xlink:href="#paypal" x="8%" y="10%"></use>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="logo-bar__item">
                                                <div class="logo-bar__link">
                                                    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                                                        <symbol id="mastercard" viewBox="75 75 400 400">
                                                            <title>mastercard</title>
                                                            <path style="fill:#FFB600;" d="M504,252c0,83.2-67.2,151.2-151.2,151.2c-83.2,0-151.2-68-151.2-151.2l0,0
																			c0-83.2,67.2-151.2,150.4-151.2C436.8,100.8,504,168.8,504,252L504,252z"/>
                                                            <path style="fill:#F7981D;" d="M352.8,100.8c83.2,0,151.2,68,151.2,151.2l0,0c0,83.2-67.2,151.2-151.2,151.2
																			c-83.2,0-151.2-68-151.2-151.2"/>
                                                            <path style="fill:#FF8500;" d="M352.8,100.8c83.2,0,151.2,68,151.2,151.2l0,0c0,83.2-67.2,151.2-151.2,151.2"/>
                                                            <path style="fill:#FF5050;" d="M149.6,100.8C67.2,101.6,0,168.8,0,252s67.2,151.2,151.2,151.2c39.2,0,74.4-15.2,101.6-39.2l0,0l0,0
																			c5.6-4.8,10.4-10.4,15.2-16h-31.2c-4-4.8-8-10.4-11.2-15.2h53.6c3.2-4.8,6.4-10.4,8.8-16h-71.2c-2.4-4.8-4.8-10.4-6.4-16h83.2
																			c4.8-15.2,8-31.2,8-48c0-11.2-1.6-21.6-3.2-32h-92.8c0.8-5.6,2.4-10.4,4-16h83.2c-1.6-5.6-4-11.2-6.4-16H216
																			c2.4-5.6,5.6-10.4,8.8-16h53.6c-3.2-5.6-7.2-11.2-12-16h-29.6c4.8-5.6,9.6-10.4,15.2-15.2c-26.4-24.8-62.4-39.2-101.6-39.2
																			C150.4,100.8,150.4,100.8,149.6,100.8z"/>
                                                            <path style="fill:#E52836;" d="M0,252c0,83.2,67.2,151.2,151.2,151.2c39.2,0,74.4-15.2,101.6-39.2l0,0l0,0
																			c5.6-4.8,10.4-10.4,15.2-16h-31.2c-4-4.8-8-10.4-11.2-15.2h53.6c3.2-4.8,6.4-10.4,8.8-16h-71.2c-2.4-4.8-4.8-10.4-6.4-16h83.2
																			c4.8-15.2,8-31.2,8-48c0-11.2-1.6-21.6-3.2-32h-92.8c0.8-5.6,2.4-10.4,4-16h83.2c-1.6-5.6-4-11.2-6.4-16H216
																			c2.4-5.6,5.6-10.4,8.8-16h53.6c-3.2-5.6-7.2-11.2-12-16h-29.6c4.8-5.6,9.6-10.4,15.2-15.2c-26.4-24.8-62.4-39.2-101.6-39.2h-0.8"/>
                                                            <path style="fill:#CB2026;" d="M151.2,403.2c39.2,0,74.4-15.2,101.6-39.2l0,0l0,0c5.6-4.8,10.4-10.4,15.2-16h-31.2
																			c-4-4.8-8-10.4-11.2-15.2h53.6c3.2-4.8,6.4-10.4,8.8-16h-71.2c-2.4-4.8-4.8-10.4-6.4-16h83.2c4.8-15.2,8-31.2,8-48
																			c0-11.2-1.6-21.6-3.2-32h-92.8c0.8-5.6,2.4-10.4,4-16h83.2c-1.6-5.6-4-11.2-6.4-16H216c2.4-5.6,5.6-10.4,8.8-16h53.6
																			c-3.2-5.6-7.2-11.2-12-16h-29.6c4.8-5.6,9.6-10.4,15.2-15.2c-26.4-24.8-62.4-39.2-101.6-39.2h-0.8"/>
                                                            <g>
                                                                <path style="fill:#FFFFFF;" d="M204.8,290.4l2.4-13.6c-0.8,0-2.4,0.8-4,0.8c-5.6,0-6.4-3.2-5.6-4.8l4.8-28h8.8l2.4-15.2h-8l1.6-9.6
																				h-16c0,0-9.6,52.8-9.6,59.2c0,9.6,5.6,13.6,12.8,13.6C199.2,292.8,203.2,291.2,204.8,290.4z"/>
                                                                <path style="fill:#FFFFFF;" d="M210.4,264.8c0,22.4,15.2,28,28,28c12,0,16.8-2.4,16.8-2.4l3.2-15.2c0,0-8.8,4-16.8,4
																				c-17.6,0-14.4-12.8-14.4-12.8H260c0,0,2.4-10.4,2.4-14.4c0-10.4-5.6-23.2-23.2-23.2C222.4,227.2,210.4,244.8,210.4,264.8z
																				M238.4,241.6c8.8,0,7.2,10.4,7.2,11.2H228C228,252,229.6,241.6,238.4,241.6z"/>
                                                                <path style="fill:#FFFFFF;" d="M340,290.4l3.2-17.6c0,0-8,4-13.6,4c-11.2,0-16-8.8-16-18.4c0-19.2,9.6-29.6,20.8-29.6
																				c8,0,14.4,4.8,14.4,4.8l2.4-16.8c0,0-9.6-4-18.4-4c-18.4,0-36.8,16-36.8,46.4c0,20,9.6,33.6,28.8,33.6
																				C331.2,292.8,340,290.4,340,290.4z"/>
                                                                <path style="fill:#FFFFFF;" d="M116.8,227.2c-11.2,0-19.2,3.2-19.2,3.2L95.2,244c0,0,7.2-3.2,17.6-3.2c5.6,0,10.4,0.8,10.4,5.6
																				c0,3.2-0.8,4-0.8,4s-4.8,0-7.2,0c-13.6,0-28.8,5.6-28.8,24c0,14.4,9.6,17.6,15.2,17.6c11.2,0,16-7.2,16.8-7.2l-0.8,6.4H132l6.4-44
																				C138.4,228,122.4,227.2,116.8,227.2z M120,263.2c0,2.4-1.6,15.2-11.2,15.2c-4.8,0-6.4-4-6.4-6.4c0-4,2.4-9.6,14.4-9.6
																				C119.2,263.2,120,263.2,120,263.2z"/>
                                                                <path style="fill:#FFFFFF;" d="M153.6,292c4,0,24,0.8,24-20.8c0-20-19.2-16-19.2-24c0-4,3.2-5.6,8.8-5.6c2.4,0,11.2,0.8,11.2,0.8
																				l2.4-14.4c0,0-5.6-1.6-15.2-1.6c-12,0-24,4.8-24,20.8c0,18.4,20,16.8,20,24c0,4.8-5.6,5.6-9.6,5.6c-7.2,0-14.4-2.4-14.4-2.4
																				l-2.4,14.4C136,290.4,140,292,153.6,292z"/>
                                                                <path style="fill:#FFFFFF;" d="M472.8,214.4l-3.2,21.6c0,0-6.4-8-15.2-8c-14.4,0-27.2,17.6-27.2,38.4c0,12.8,6.4,26.4,20,26.4
																				c9.6,0,15.2-6.4,15.2-6.4l-0.8,5.6h16l12-76.8L472.8,214.4z M465.6,256.8c0,8.8-4,20-12.8,20c-5.6,0-8.8-4.8-8.8-12.8
																				c0-12.8,5.6-20.8,12.8-20.8C462.4,243.2,465.6,247.2,465.6,256.8z"/>
                                                                <path style="fill:#FFFFFF;" d="M29.6,291.2l9.6-57.6l1.6,57.6H52l20.8-57.6L64,291.2h16.8l12.8-76.8H67.2l-16,47.2l-0.8-47.2H27.2
																				l-12.8,76.8H29.6z"/>
                                                                <path style="fill:#FFFFFF;" d="M277.6,291.2c4.8-26.4,5.6-48,16.8-44c1.6-10.4,4-14.4,5.6-18.4c0,0-0.8,0-3.2,0
																				c-7.2,0-12.8,9.6-12.8,9.6l1.6-8.8h-15.2L260,292h17.6V291.2z"/>
                                                                <path style="fill:#FFFFFF;" d="M376.8,227.2c-11.2,0-19.2,3.2-19.2,3.2l-2.4,13.6c0,0,7.2-3.2,17.6-3.2c5.6,0,10.4,0.8,10.4,5.6
																				c0,3.2-0.8,4-0.8,4s-4.8,0-7.2,0c-13.6,0-28.8,5.6-28.8,24c0,14.4,9.6,17.6,15.2,17.6c11.2,0,16-7.2,16.8-7.2l-0.8,6.4H392l6.4-44
																				C399.2,228,382.4,227.2,376.8,227.2z M380.8,263.2c0,2.4-1.6,15.2-11.2,15.2c-4.8,0-6.4-4-6.4-6.4c0-4,2.4-9.6,14.4-9.6
																				C380,263.2,380,263.2,380.8,263.2z"/>
                                                                <path style="fill:#FFFFFF;" d="M412,291.2c4.8-26.4,5.6-48,16.8-44c1.6-10.4,4-14.4,5.6-18.4c0,0-0.8,0-3.2,0
																				c-7.2,0-12.8,9.6-12.8,9.6l1.6-8.8h-15.2L394.4,292H412V291.2z"/>
                                                            </g>
                                                            <g>
                                                                <path style="fill:#DCE5E5;" d="M180,279.2c0,9.6,5.6,13.6,12.8,13.6c5.6,0,10.4-1.6,12-2.4l2.4-13.6c-0.8,0-2.4,0.8-4,0.8
																			c-5.6,0-6.4-3.2-5.6-4.8l4.8-28h8.8l2.4-15.2h-8l1.6-9.6"/>
                                                                <path style="fill:#DCE5E5;" d="M218.4,264.8c0,22.4,7.2,28,20,28c12,0,16.8-2.4,16.8-2.4l3.2-15.2c0,0-8.8,4-16.8,4
																			c-17.6,0-14.4-12.8-14.4-12.8H260c0,0,2.4-10.4,2.4-14.4c0-10.4-5.6-23.2-23.2-23.2C222.4,227.2,218.4,244.8,218.4,264.8z
																			M238.4,241.6c8.8,0,10.4,10.4,10.4,11.2H228C228,252,229.6,241.6,238.4,241.6z"/>
                                                                <path style="fill:#DCE5E5;" d="M340,290.4l3.2-17.6c0,0-8,4-13.6,4c-11.2,0-16-8.8-16-18.4c0-19.2,9.6-29.6,20.8-29.6
																			c8,0,14.4,4.8,14.4,4.8l2.4-16.8c0,0-9.6-4-18.4-4c-18.4,0-28.8,16-28.8,46.4c0,20,1.6,33.6,20.8,33.6
																			C331.2,292.8,340,290.4,340,290.4z"/>
                                                                <path style="fill:#DCE5E5;" d="M95.2,244.8c0,0,7.2-3.2,17.6-3.2c5.6,0,10.4,0.8,10.4,5.6c0,3.2-0.8,4-0.8,4s-4.8,0-7.2,0
																			c-13.6,0-28.8,5.6-28.8,24c0,14.4,9.6,17.6,15.2,17.6c11.2,0,16-7.2,16.8-7.2l-0.8,6.4H132l6.4-44c0-18.4-16-19.2-22.4-19.2
																			M128,263.2c0,2.4-9.6,15.2-19.2,15.2c-4.8,0-6.4-4-6.4-6.4c0-4,2.4-9.6,14.4-9.6C119.2,263.2,128,263.2,128,263.2z"/>
                                                                <path style="fill:#DCE5E5;" d="M136,290.4c0,0,4.8,1.6,18.4,1.6c4,0,24,0.8,24-20.8c0-20-19.2-16-19.2-24c0-4,3.2-5.6,8.8-5.6
																			c2.4,0,11.2,0.8,11.2,0.8l2.4-14.4c0,0-5.6-1.6-15.2-1.6c-12,0-16,4.8-16,20.8c0,18.4,12,16.8,12,24c0,4.8-5.6,5.6-9.6,5.6"/>
                                                                <path style="fill:#DCE5E5;" d="M469.6,236c0,0-6.4-8-15.2-8c-14.4,0-19.2,17.6-19.2,38.4c0,12.8-1.6,26.4,12,26.4
																			c9.6,0,15.2-6.4,15.2-6.4l-0.8,5.6h16l12-76.8 M468.8,256.8c0,8.8-7.2,20-16,20c-5.6,0-8.8-4.8-8.8-12.8c0-12.8,5.6-20.8,12.8-20.8
																			C462.4,243.2,468.8,247.2,468.8,256.8z"/>
                                                                <path style="fill:#DCE5E5;" d="M29.6,291.2l9.6-57.6l1.6,57.6H52l20.8-57.6L64,291.2h16.8l12.8-76.8h-20l-22.4,47.2l-0.8-47.2h-8.8
																			l-27.2,76.8H29.6z"/>
                                                                <path style="fill:#DCE5E5;" d="M260.8,291.2h16.8c4.8-26.4,5.6-48,16.8-44c1.6-10.4,4-14.4,5.6-18.4c0,0-0.8,0-3.2,0
																			c-7.2,0-12.8,9.6-12.8,9.6l1.6-8.8"/>
                                                                <path style="fill:#DCE5E5;" d="M355.2,244.8c0,0,7.2-3.2,17.6-3.2c5.6,0,10.4,0.8,10.4,5.6c0,3.2-0.8,4-0.8,4s-4.8,0-7.2,0
																			c-13.6,0-28.8,5.6-28.8,24c0,14.4,9.6,17.6,15.2,17.6c11.2,0,16-7.2,16.8-7.2l-0.8,6.4H392l6.4-44c0-18.4-16-19.2-22.4-19.2
																			M388,263.2c0,2.4-9.6,15.2-19.2,15.2c-4.8,0-6.4-4-6.4-6.4c0-4,2.4-9.6,14.4-9.6C380,263.2,388,263.2,388,263.2z"/>
                                                                <path style="fill:#DCE5E5;" d="M395.2,291.2H412c4.8-26.4,5.6-48,16.8-44c1.6-10.4,4-14.4,5.6-18.4c0,0-0.8,0-3.2,0
																			c-7.2,0-12.8,9.6-12.8,9.6l1.6-8.8"/>
                                                        </symbol>
                                                    </svg>
                                                    <svg class="icon" viewBox="0 0 44 33">
                                                        <use xlink:href="#mastercard" x="3%" y="6%"></use>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="logo-bar__item">
                                                <div class="logo-bar__link">
                                                    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                                                        <symbol id="discover" viewBox="75 75 400 400">
                                                            <title>discover</title>
                                                            <circle style="fill:#EF9122;" cx="263.2" cy="211.6" r="41.6"/>
                                                            <path style="fill:#F26E21;" d="M221.6,211.6c0-23.2,18.4-41.6,41.6-41.6s41.6,18.4,41.6,41.6s-18.4,41.6-41.6,41.6"/>
                                                            <path style="fill:#F44500;" d="M234.4,182c16-16,42.4-16,58.4,0s16,42.4,0,58.4"/>
                                                            <path style="fill:#595A5B;" d="M22.4,172.4H0v78.4h22.4c12,0,20.8-3.2,28-8.8c8.8-7.2,14.4-18.4,14.4-30.4
																			C64.8,188.4,48,172.4,22.4,172.4z M40.8,231.6c-4.8,4-11.2,6.4-20.8,6.4h-4.8v-52h4c9.6,0,16,1.6,20.8,6.4c5.6,4.8,8.8,12,8.8,19.2
																			C49.6,218.8,46.4,226.8,40.8,231.6z"/>
                                                            <rect id="SVGCleanerId_0" x="72" y="172.4" style="fill:#595A5B;" width="15.2" height="78.4"/>
                                                            <path style="fill:#595A5B;" d="M125.6,202.8c-9.6-3.2-12-5.6-12-9.6c0-4.8,4.8-8.8,11.2-8.8c4.8,0,8.8,1.6,12.8,6.4l8-10.4
																			c-6.4-5.6-14.4-8.8-23.2-8.8c-13.6,0-24.8,9.6-24.8,22.4c0,11.2,4.8,16,19.2,21.6c6.4,2.4,8.8,3.2,10.4,4.8c3.2,1.6,4.8,4.8,4.8,8
																			c0,6.4-4.8,11.2-12,11.2s-13.6-4-16.8-10.4l-9.6,9.6c7.2,10.4,16,15.2,27.2,15.2c16,0,27.2-10.4,27.2-25.6
																			C148,214.8,143.2,209.2,125.6,202.8z"/>
                                                            <path style="fill:#3B3D3F;" d="M152.8,211.6c0,23.2,18.4,40.8,41.6,40.8c6.4,0,12-1.6,19.2-4.8v-18.4c-6.4,6.4-12,8.8-18.4,8.8
																			c-15.2,0-26.4-11.2-26.4-27.2c0-15.2,11.2-27.2,25.6-27.2c7.2,0,12.8,2.4,19.2,8.8V174c-6.4-3.2-12-4.8-19.2-4.8
																			C172,170.8,152.8,189.2,152.8,211.6z"/>
                                                            <polygon style="fill:#3B3D3F;" points="339.2,225.2 318.4,172.4 301.6,172.4 334.4,253.2 343.2,253.2 377.6,172.4 360.8,172.4 "/>
                                                            <polygon style="fill:#3B3D3F;" points="384,250.8 428,250.8 428,238 400,238 400,216.4 427.2,216.4 427.2,202.8 400,202.8 400,186 428,186 428,172.4
																			384,172.4 "/>
                                                            <g>
                                                                <path style="fill:#3B3D3F;" d="M471.2,218c12-2.4,18.4-10.4,18.4-22.4c0-14.4-10.4-23.2-28-23.2h-23.2v78.4h15.2v-31.2h2.4
																				l21.6,31.2H496L471.2,218z M458.4,208.4h-4.8v-24h4.8c9.6,0,15.2,4,15.2,12S468,208.4,458.4,208.4z"/>
                                                                <path style="fill:#3B3D3F;" d="M22.4,172.4H0v78.4h22.4c12,0,20.8-3.2,28-8.8c8.8-7.2,14.4-18.4,14.4-30.4
																				C64.8,188.4,48,172.4,22.4,172.4z M40.8,231.6c-4.8,4-11.2,6.4-20.8,6.4h-4.8v-52h4c9.6,0,16,1.6,20.8,6.4c5.6,4.8,8.8,12,8.8,19.2
																				C49.6,218.8,46.4,226.8,40.8,231.6z"/>
                                                            </g>
                                                            <g>
                                                                <rect id="SVGCleanerId_0_1_" x="72" y="172.4" style="fill:#595A5B;" width="15.2" height="78.4"/>
                                                            </g>
                                                            <g>
                                                                <path style="fill:#595A5B;" d="M125.6,202.8c-9.6-3.2-12-5.6-12-9.6c0-4.8,4.8-8.8,11.2-8.8c4.8,0,8.8,1.6,12.8,6.4l8-10.4
																				c-6.4-5.6-14.4-8.8-23.2-8.8c-13.6,0-24.8,9.6-24.8,22.4c0,11.2,4.8,16,19.2,21.6c6.4,2.4,8.8,3.2,10.4,4.8c3.2,1.6,4.8,4.8,4.8,8
																				c0,6.4-4.8,11.2-12,11.2s-13.6-4-16.8-10.4l-9.6,9.6c7.2,10.4,16,15.2,27.2,15.2c16,0,27.2-10.4,27.2-25.6
																				C148,214.8,143.2,209.2,125.6,202.8z"/>
                                                                <path style="fill:#595A5B;" d="M195.2,252.4c6.4,0,12-1.6,19.2-4.8v-18.4c-6.4,6.4-12,8.8-18.4,8.8c-15.2,0-26.4-11.2-26.4-27.2
																				c0-8,3.2-14.4,8-20l-10.4-10.4c-8,7.2-13.6,18.4-13.6,30.4C152.8,234.8,171.2,252.4,195.2,252.4z"/>
                                                            </g>
                                                            <path style="fill:#3B3D3F;" d="M471.2,218c12-2.4,18.4-10.4,18.4-22.4c0-14.4-10.4-23.2-28-23.2h-23.2v78.4h15.2v-31.2h2.4l21.6,31.2H496L471.2,218z
																			M458.4,208.4h-4.8v-24h4.8c9.6,0,15.2,4,15.2,12S468,208.4,458.4,208.4z"/>
                                                            <g>
                                                                <path style="fill:#F26E21;" d="M112.8,323.6v-44l30.4,31.2V282h6.4v44l-30.4-31.2v28.8L112.8,323.6L112.8,323.6z"/>
                                                                <path style="fill:#F26E21;" d="M181.6,288.4h-16.8v9.6h16v6.4h-16V318h16.8v5.6h-23.2V282h23.2V288.4z"/>
                                                                <path style="fill:#F26E21;" d="M201.6,288.4v35.2h-6.4v-35.2h-9.6v-5.6h25.6v5.6H201.6z"/>
                                                                <path style="fill:#F26E21;" d="M220.8,282.8l10.4,28l11.2-29.6l10.4,29.6l11.2-28h8l-18.4,44l-10.4-29.6L232,326.8l-17.6-44H220.8z
																				"/>
                                                                <path style="fill:#F26E21;" d="M272.8,302.8c0-5.6,2.4-11.2,6.4-15.2s9.6-6.4,15.2-6.4s11.2,2.4,15.2,6.4s6.4,9.6,6.4,15.2
																				s-2.4,11.2-6.4,15.2s-9.6,6.4-15.2,6.4s-10.4-1.6-14.4-5.6C275.2,314.8,272.8,310,272.8,302.8z M279.2,302.8c0,4.8,1.6,8,4.8,11.2
																				c3.2,3.2,6.4,4.8,10.4,4.8s8-1.6,11.2-4.8c3.2-3.2,4.8-6.4,4.8-11.2c0-4.8-1.6-8-4.8-11.2c-3.2-3.2-6.4-4.8-11.2-4.8
																				c-4,0-8,1.6-11.2,4.8C280.8,294.8,279.2,298.8,279.2,302.8z"/>
                                                                <path style="fill:#F26E21;" d="M338.4,306l12.8,17.6h-8l-12-16.8h-0.8v16.8H324V282h7.2c5.6,0,9.6,0.8,12,3.2c2.4,2.4,4,5.6,4,8.8
																				c0,3.2-0.8,5.6-2.4,7.2C343.2,304.4,340.8,306,338.4,306z M330.4,301.2h1.6c5.6,0,8.8-2.4,8.8-6.4s-3.2-6.4-8.8-6.4h-2.4v12.8
																				H330.4z"/>
                                                                <path style="fill:#F26E21;" d="M363.2,298.8l16-16.8h8l-18.4,18.4l18.4,22.4h-8L364,304.4l-1.6,1.6v16.8H356v-41.6h6.4v17.6H363.2z
																				"/>
                                                            </g>
                                                            <g>
                                                                <polygon style="fill:#3B3D3F;" points="414.4,238 400,238 400,223.6 384,207.6 384,250.8 427.2,250.8 	"/>
                                                                <polygon style="fill:#3B3D3F;" points="356.8,180.4 339.2,225.2 318.4,172.4 301.6,172.4 334.4,253.2 343.2,253.2 368.8,192.4 	"/>
                                                            </g>
                                                        </symbol>
                                                    </svg>
                                                    <svg class="icon" viewBox="0 0 44 33">
                                                        <use xlink:href="#discover" x="6%" y="10%"></use>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="logo-bar__item">
                                                <div class="logo-bar__link">
                                                    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                                                        <symbol id="americanexpress" viewBox="75 75 400 400">
                                                            <title>americanexpress</title>
                                                            <polygon style="fill:#2FABF7;" points="43.2,207.6 60.8,207.6 52,185.2 "/>
                                                            <path style="fill:#228FE0;" d="M261.6,188.4c-1.6-0.8-4-0.8-6.4-0.8h-16v12.8h16c2.4,0,4.8,0,6.4-0.8s2.4-3.2,2.4-5.6
																			C264.8,190.8,263.2,189.2,261.6,188.4z"/>
                                                            <path style="fill:#0571C1;" d="M432.8,164.4v9.6l-4.8-9.6h-37.6v9.6l-4.8-9.6h-51.2c-8.8,0-16,1.6-22.4,4.8v-4.8h-36v4.8
																			c-4-3.2-8.8-4.8-15.2-4.8H132l-8.8,20l-8.8-20H73.6v9.6l-4.8-9.6H34.4l-16,37.6L0,243.6h18.4h22.4l4.8-12.8h11.2l4.8,12.8H108V234
																			l4,9.6h23.2l4-9.6v9.6h111.2v-20.8h1.6c1.6,0,1.6,0,1.6,2.4v17.6h57.6V238c4.8,2.4,12,4.8,21.6,4.8h24l4.8-12.8h11.2l4.8,12.8H424
																			v-12l7.2,12h37.6v-78.4H432.8L432.8,164.4z M162.4,231.6h-13.6v-44l-19.2,44h-12l-19.2-44v44H71.2l-5.6-12H38.4l-4.8,12.8H18.4
																			l24-56.8h20l22.4,53.6v-53.6h21.6L124,214l16-38.4h22.4V231.6z M216.8,187.6h-31.2V198H216v11.2h-30.4v11.2h31.2v12H172v-56.8h44.8
																			V187.6z M276.8,210.8c1.6,3.2,2.4,5.6,2.4,10.4v11.2h-13.6v-7.2c0-3.2,0-8-2.4-11.2c-2.4-2.4-4.8-2.4-9.6-2.4h-14.4v20.8h-13.6
																			v-56.8H256c7.2,0,12,0,16,2.4s6.4,6.4,6.4,12.8c0,8.8-5.6,13.6-9.6,15.2C272.8,206.8,275.2,209.2,276.8,210.8z M300.8,231.6h-13.6
																			v-56.8h13.6V231.6z M458.4,231.6h-19.2l-25.6-42.4v42.4h-27.2l-4.8-12h-28l-4.8,12.8h-15.2c-6.4,0-14.4-1.6-19.2-6.4
																			c-4.8-4.8-7.2-11.2-7.2-21.6c0-8,1.6-16,7.2-22.4c4-4.8,11.2-6.4,20-6.4h12.8v12h-12.8c-4.8,0-7.2,0.8-10.4,3.2
																			c-2.4,2.4-4,7.2-4,12.8c0,6.4,0.8,10.4,4,13.6c2.4,2.4,5.6,3.2,9.6,3.2h5.6l18.4-44h20L400,230v-53.6h20l23.2,39.2v-39.2h13.6v55.2
																			L458.4,231.6L458.4,231.6z"/>
                                                            <g>
                                                                <polygon style="fill:#228FE0;" points="358.4,207.6 376.8,207.6 368,185.2 	"/>
                                                                <polygon style="fill:#228FE0;" points="222.4,322.8 222.4,277.2 201.6,299.6 	"/>
                                                            </g>
                                                            <polygon style="fill:#2FABF7;" points="136.8,282.8 136.8,293.2 166.4,293.2 166.4,304.4 136.8,304.4 136.8,316.4 169.6,316.4
																			184.8,299.6 170.4,282.8 "/>
                                                            <path id="SVGCleanerId_0" style="fill:#228FE0;" d="M252.8,282.8H236v14.4h17.6c4.8,0,8-2.4,8-7.2
																			C260.8,285.2,257.6,282.8,252.8,282.8z"/>
                                                            <path style="fill:#0571C1;" d="M500,296.4v-36h-9.6h-24c-7.2,0-12.8,1.6-16.8,4.8v-4.8h-36.8c-5.6,0-12.8,1.6-16,4.8v-4.8H332v4.8
																			c-4.8-4-13.6-4.8-17.6-4.8h-43.2v4.8c-4-4-13.6-4.8-18.4-4.8h-48l-11.2,12l-10.4-12h-72v78.4h70.4l11.2-12l10.4,12h43.2v-18.4h5.6
																			c5.6,0,12.8,0,18.4-2.4v21.6h36v-20.8h1.6c2.4,0,2.4,0,2.4,2.4v18.4h108.8c7.2,0,14.4-1.6,18.4-4.8v4.8H472c7.2,0,14.4-0.8,19.2-4
																			l0,0c8-4.8,12.8-13.6,12.8-24C504,306,502.4,300.4,500,296.4z M252,309.2h-16v19.2h-25.6l-16-18.4l-16.8,18.4h-52.8v-56.8h53.6
																			l16,18.4l16.8-18.4h42.4c10.4,0,22.4,3.2,22.4,18.4C275.2,306,264,309.2,252,309.2z M332,306c1.6,2.4,2.4,5.6,2.4,10.4v11.2h-13.6
																			v-7.2c0-3.2,0-8.8-2.4-11.2c-1.6-2.4-4.8-2.4-9.6-2.4h-14.4v20.8h-13.6v-56.8h30.4c6.4,0,12,0,16,2.4s7.2,6.4,7.2,12.8
																			c0,8.8-5.6,13.6-9.6,15.2C328.8,302.8,331.2,304.4,332,306z M387.2,282.8H356v10.4h30.4v11.2H356v11.2h31.2v12h-44.8v-56.8h44.8
																			V282.8z M420.8,327.6h-25.6v-12h25.6c2.4,0,4,0,5.6-1.6c0.8-0.8,1.6-2.4,1.6-4s-0.8-3.2-1.6-4c-0.8-0.8-2.4-1.6-4.8-1.6
																			c-12.8-0.8-28,0-28-17.6c0-8,4.8-16.8,19.2-16.8h26.4v13.6h-24.8c-2.4,0-4,0-5.6,0.8s-1.6,2.4-1.6,4c0,2.4,1.6,3.2,3.2,4
																			s3.2,0.8,4.8,0.8h7.2c7.2,0,12,1.6,15.2,4.8c2.4,2.4,4,6.4,4,12C441.6,322,434.4,327.6,420.8,327.6z M489.6,322
																			c-3.2,3.2-8.8,5.6-16.8,5.6h-25.6v-12h25.6c2.4,0,4,0,5.6-1.6c0.8-0.8,1.6-2.4,1.6-4s-0.8-3.2-1.6-4c-0.8-0.8-2.4-1.6-4.8-1.6
																			c-12.8-0.8-28,0-28-17.6c0-8,4.8-16.8,19.2-16.8h26.4v13.6h-24c-2.4,0-4,0-5.6,0.8s-1.6,2.4-1.6,4c0,2.4,0.8,3.2,3.2,4
																			c1.6,0.8,3.2,0.8,4.8,0.8h7.2c7.2,0,12,1.6,15.2,4.8c0.8,0,0.8,0.8,0.8,0.8c2.4,3.2,3.2,7.2,3.2,11.2
																			C494.4,314.8,492.8,318.8,489.6,322z"/>
                                                            <path id="SVGCleanerId_1" style="fill:#228FE0;" d="M317.6,284.4c-1.6-0.8-4-0.8-6.4-0.8h-16v12.8h16c2.4,0,4.8,0,6.4-0.8
																			s2.4-3.2,2.4-5.6C320.8,286.8,319.2,285.2,317.6,284.4z"/>
                                                            <g>
                                                                <path style="fill:#228FE0;" d="M261.6,188.4c-1.6-0.8-4-0.8-6.4-0.8h-16v12.8h16c2.4,0,4.8,0,6.4-0.8s2.4-3.2,2.4-5.6
																				C264.8,190.8,263.2,189.2,261.6,188.4z"/>
                                                                <polygon style="fill:#228FE0;" points="358.4,207.6 376.8,207.6 368,185.2 	"/>
                                                                <polygon style="fill:#228FE0;" points="222.4,322.8 222.4,277.2 201.6,299.6 	"/>
                                                            </g>
                                                            <g>
                                                                <path id="SVGCleanerId_0_1_" style="fill:#228FE0;" d="M252.8,282.8H236v14.4h17.6c4.8,0,8-2.4,8-7.2
																				C260.8,285.2,257.6,282.8,252.8,282.8z"/>
                                                            </g>
                                                            <g>
                                                                <path id="SVGCleanerId_1_1_" style="fill:#228FE0;" d="M317.6,284.4c-1.6-0.8-4-0.8-6.4-0.8h-16v12.8h16c2.4,0,4.8,0,6.4-0.8
																				s2.4-3.2,2.4-5.6C320.8,286.8,319.2,285.2,317.6,284.4z"/>
                                                            </g>
                                                            <g>
                                                                <polygon style="fill:#2FABF7;" points="247.2,326 236,314 236,327.6 209.6,327.6 193.6,309.2 176,327.6 123.2,327.6 123.2,271.6
																				176.8,271.6 193.6,290 201.6,280.4 181.6,260.4 111.2,260.4 111.2,338.8 181.6,338.8 193.6,326.8 204,338.8 247.2,338.8 	"/>
                                                                <polygon style="fill:#2FABF7;" points="164,242.8 153.6,231.6 148.8,231.6 148.8,226.8 136.8,214.8 128.8,231.6 117.6,231.6
																				98.4,187.6 98.4,231.6 71.2,231.6 65.6,219.6 38.4,219.6 32.8,231.6 18.4,231.6 42.4,175.6 62.4,175.6 84.8,229.2 84.8,175.6
																				96.8,175.6 85.6,164.4 73.6,164.4 73.6,174 69.6,164.4 34.4,164.4 18.4,202 0,242.8 18.4,242.8 41.6,242.8 46.4,230.8 57.6,230.8
																				63.2,242.8 108,242.8 108,233.2 112,242.8 135.2,242.8 139.2,233.2 139.2,242.8 	"/>
                                                                <polygon style="fill:#2FABF7;" points="127.2,206 114.4,193.2 124,214 	"/>
                                                            </g>
                                                            <g>
                                                                <path style="fill:#228FE0;" d="M491.2,334.8c7.2-4.8,12-12.8,12.8-21.6L492.8,302c0.8,2.4,1.6,4.8,1.6,8c0,4.8-1.6,8.8-4.8,12
																			c-3.2,3.2-8.8,5.6-16.8,5.6h-25.6v-12h25.6c2.4,0,4,0,5.6-1.6c0.8-0.8,1.6-2.4,1.6-4s-0.8-3.2-1.6-4c-0.8-0.8-2.4-1.6-4.8-1.6
																			c-12.8-0.8-28,0-28-17.6c0-8,4.8-15.2,16.8-16.8l-8.8-8.8c-1.6,0.8-2.4,1.6-3.2,1.6V258h-36.8c-5.6,0-12.8,1.6-16,4.8V258H332v4.8
																			c-4.8-4-13.6-4.8-17.6-4.8h-43.2v4.8c-4-4-13.6-4.8-18.4-4.8h-48l-11.2,12l-10.4-12h-8.8l24,24l12-12.8h42.4
																			c10.4,0,22.4,3.2,22.4,18.4c0,16-11.2,19.2-23.2,19.2h-16v12l12,12v-12h4c5.6,0,12.8,0,18.4-2.4V338h36v-20.8h1.6
																			c2.4,0,2.4,0,2.4,2.4V338h108.8c7.2,0,14.4-1.6,18.4-4.8v4.8H472C478.4,338.8,485.6,338,491.2,334.8L491.2,334.8z M332,306
																			c1.6,2.4,2.4,5.6,2.4,10.4v11.2h-13.6v-7.2c0-3.2,0-8.8-2.4-11.2c-1.6-2.4-4.8-2.4-9.6-2.4h-14.4v20.8h-13.6v-56.8h30.4
																			c6.4,0,12,0,16,2.4s7.2,6.4,7.2,12.8c0,8.8-5.6,13.6-9.6,15.2C328.8,302.8,331.2,304.4,332,306z M387.2,282.8H356v10.4h30.4v11.2
																			H356v11.2h31.2v12h-44.8v-56.8h44.8V282.8z M420.8,327.6h-25.6v-12h25.6c2.4,0,4,0,5.6-1.6c0.8-0.8,1.6-2.4,1.6-4s-0.8-3.2-1.6-4
																			c-0.8-0.8-2.4-1.6-4.8-1.6c-12.8-0.8-28,0-28-17.6c0-8,4.8-16.8,19.2-16.8h26.4v13.6h-24.8c-2.4,0-4,0-5.6,0.8s-1.6,2.4-1.6,4
																			c0,2.4,1.6,3.2,3.2,4s3.2,0.8,4.8,0.8h7.2c7.2,0,12,1.6,15.2,4.8c2.4,2.4,4,6.4,4,12C441.6,322,434.4,327.6,420.8,327.6z"/>
                                                                <path style="fill:#228FE0;" d="M459.2,288.4c0,2.4,0.8,3.2,3.2,4c1.6,0.8,3.2,0.8,4.8,0.8h7.2c4.8,0,8,0.8,11.2,2.4l-12-12h-7.2
																			c-2.4,0-4,0-5.6,0.8C460,285.2,459.2,286.8,459.2,288.4z"/>
                                                                <polygon style="fill:#228FE0;" points="431.2,240.4 432.8,242.8 433.6,242.8 	"/>
                                                                <polygon style="fill:#228FE0;" points="387.2,196.4 400.8,229.2 400.8,210 	"/>
                                                                <path style="fill:#228FE0;" d="M250.4,222.8h1.6c1.6,0,1.6,0,1.6,2.4v17.6h57.6V238c4.8,2.4,12,4.8,21.6,4.8h24l4.8-12.8h11.2
																			l4.8,12.8H424v-8l-11.2-11.2v8.8h-27.2l-4-12.8h-28l-4.8,12.8h-15.2c-6.4,0-14.4-1.6-19.2-6.4c-4.8-4.8-7.2-11.2-7.2-21.6
																			c0-8,1.6-16,7.2-22.4c4-4.8,11.2-6.4,20-6.4h12.8v12h-12.8c-4.8,0-7.2,0.8-10.4,3.2c-2.4,2.4-4,7.2-4,12.8c0,6.4,0.8,10.4,4,13.6
																			c2.4,2.4,5.6,3.2,9.6,3.2h5.6l18.4-44h8l-11.2-11.2h-20.8c-8.8,0-16,1.6-22.4,4.8v-4.8H276v4.8c-4-3.2-8.8-4.8-15.2-4.8H132
																			l-8.8,20l-8.8-20H79.2l11.2,11.2h16L120,206l4.8,4.8l14.4-35.2h22.4v56.8H148v-44l-13.6,32l23.2,23.2h92L250.4,222.8z M287.2,175.6
																			h13.6v56.8h-13.6V175.6z M216.8,187.6h-31.2V198H216v11.2h-30.4v11.2h31.2v12H172v-56.8h44.8V187.6z M239.2,231.6h-13.6v-56.8H256
																			c7.2,0,12,0,16,2.4s6.4,6.4,6.4,12.8c0,8.8-5.6,13.6-9.6,15.2c3.2,0.8,5.6,3.2,6.4,4.8c1.6,3.2,2.4,5.6,2.4,10.4v11.2H264v-7.2
																			c0-3.2,0-8-2.4-11.2c-0.8-1.6-3.2-1.6-8-1.6h-14.4L239.2,231.6L239.2,231.6z"/>
                                                        </symbol>
                                                    </svg>
                                                    <svg class="icon" viewBox="0 0 44 33">
                                                        <use xlink:href="#americanexpress" x="3%" y="8%"></use>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="logo-bar__item">
                                                <div class="logo-bar__link">
                                                    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                                                        <symbol id="googlewallet" viewBox="75 75 360 360">
                                                            <title>googlewallet</title>
                                                            <path style="fill:#FFFFFF;" d="M512,402.281c0,16.716-13.55,30.267-30.265,30.267H30.265C13.55,432.548,0,418.996,0,402.281V109.718
																			c0-16.716,13.55-30.266,30.265-30.266h451.47c16.716,0,30.265,13.551,30.265,30.266V402.281L512,402.281z"/>
                                                            <path style="fill:#1476C6;" d="M356.542,132.331h-13.356c-4.611,0-8.348-3.736-8.348-8.348c0-4.612,3.736-8.348,8.348-8.348h13.356
																			c4.611,0,8.348,3.736,8.348,8.348C364.89,128.595,361.153,132.331,356.542,132.331z"/>
                                                            <path style="fill:#ED114C;" d="M393.644,132.331h-13.356c-4.611,0-8.348-3.736-8.348-8.348c0-4.612,3.736-8.348,8.348-8.348h13.356
																			c4.611,0,8.348,3.736,8.348,8.348C401.992,128.595,398.255,132.331,393.644,132.331z"/>
                                                            <path style="fill:#F98E19;" d="M430.746,132.331H417.39c-4.611,0-8.348-3.736-8.348-8.348c0-4.612,3.736-8.348,8.348-8.348h13.356
																			c4.611,0,8.348,3.736,8.348,8.348C439.094,128.595,435.357,132.331,430.746,132.331z"/>
                                                            <path style="fill:#48C92D;" d="M467.846,132.331H454.49c-4.611,0-8.348-3.736-8.348-8.348c0-4.612,3.736-8.348,8.348-8.348h13.356
																			c4.611,0,8.348,3.736,8.348,8.348C476.194,128.595,472.457,132.331,467.846,132.331z"/>
                                                            <path style="fill:#1476C6;" d="M323.76,387.217H188.24c-4.611,0-8.348-3.736-8.348-8.348s3.736-8.348,8.348-8.348h135.52
																			c4.611,0,8.348,3.736,8.348,8.348C332.107,383.48,328.371,387.217,323.76,387.217z"/>
                                                            <path style="fill:#48C92D;" d="M334.633,212.653c-3.161-13.034-7.506-26.066-13.43-38.312c-3.159-6.32-9.874-10.665-16.987-10.665
																			c-2.765,0-5.526,0.791-7.898,1.975c-9.479,4.342-13.43,15.8-8.689,24.884c9.479,20.145,14.217,41.474,14.217,63.591
																			c0,22.121-4.739,43.452-14.217,63.199c0,0.398-1.973,3.95-1.973,7.904c0,1.184,0,2.763,0.395,4.343
																			c1.183,5.134,4.739,10.27,10.268,12.64c2.372,1.184,5.132,1.973,7.898,1.973c6.717,0,13.039-3.951,16.593-9.875
																			c3.552-7.109,7.504-16.196,10.663-28.043c1.186-3.555,1.976-7.112,2.765-10.664c3.161-13.431,4.739-27.255,4.739-41.478
																			C339.374,240.304,337.792,226.084,334.633,212.653z"/>
                                                            <path style="fill:#ED114C;" d="M256.747,193.3c-0.394-0.396-0.789-1.186-1.184-1.579c-1.184-1.582-2.765-3.161-4.343-3.951
																			c-0.85-0.728-1.779-1.291-2.755-1.743c-0.004-0.077-0.009-0.155-0.011-0.23c-1.015-0.341-2.028-0.589-3.041-0.784
																			c-0.071-0.014-0.144-0.029-0.213-0.043c-0.21-0.039-0.422-0.071-0.634-0.105c-0.417-0.068-0.839-0.12-1.266-0.158
																			c-0.098-0.009-0.196-0.02-0.296-0.028c-0.552-0.041-1.106-0.069-1.661-0.069c-2.763,0-4.343,0.394-6.32,1.184
																			c-1.973,0.79-4.343,1.973-6.322,3.948c-1.973,1.977-3.157,4.345-3.948,6.716c-1.578,4.344-1.578,10.665,1.581,15.402
																			c6.32,9.877,9.874,21.331,11.059,33.181c0.397,3.16,0.397,6.318,0.397,9.48c0,15.009-3.952,29.625-11.854,42.661l-0.787,0.789
																			c-0.431,0.859-0.739,1.838-0.997,2.865c-0.274,0.877-0.459,1.751-0.577,2.628c-0.002,0.011-0.004,0.023-0.007,0.036
																			c0-0.002,0.002-0.003,0.002-0.006c-0.187,1.451-0.185,2.902-0.002,4.353c0.395,5.527,3.554,10.662,8.689,13.824
																			c1.184,0.788,2.765,1.184,3.95,1.973c1.583,0.394,3.556,0.79,5.134,0.79c6.322,0,11.848-3.162,15.404-8.691
																			c9.876-16.195,15.407-34.366,16.985-53.325c0-2.37,0.395-5.133,0.395-7.504C273.732,232.405,267.805,211.47,256.747,193.3z"/>
                                                            <path style="fill:#F98E19;" d="M301.059,237.538c-11.493-18.541-27.865-34.992-47.147-47.723c0.598,0.598,1.159,1.25,1.65,1.906
																			c0.395,0.393,0.791,1.183,1.184,1.579c11.059,18.169,16.985,39.104,17.38,61.618c0,2.371-0.395,5.134-0.395,7.504
																			c-0.05,0.602-0.116,1.201-0.174,1.802c8.211,16.351,12.494,34.765,12.494,53.892v5.532v0.394c0-1.973,0.789-4.344,1.183-6.318
																			c0.395,0,0.395-0.398,0.395-0.398c9.479-19.748,14.217-41.079,14.217-63.199C301.846,246.624,301.451,241.094,301.059,237.538z"/>
                                                            <path style="fill:#1476C6;" d="M224.152,300.838c0.258-1.027,0.568-2.006,0.997-2.865l0.787-0.789
																			c7.903-13.036,11.854-27.651,11.854-42.661c0-3.162,0-6.32-0.397-9.48c-0.032-0.318-0.071-0.636-0.107-0.954
																			c-1.548-2.075-3.207-4.11-4.956-6.103c-0.004-0.004-0.009-0.01-0.016-0.016c-0.443-0.505-0.892-1.007-1.348-1.507
																			c-5.305-5.88-11.295-11.297-17.804-16.121c-0.114-0.082-0.222-0.169-0.331-0.254c0,0.002,0,0.006,0.002,0.009
																			c-4.754-3.498-9.778-6.685-15.015-9.491c-2.367-1.183-5.132-1.973-7.898-1.973c-6.318,0-11.849,3.556-15.006,9.086
																			c-4.348,8.292-1.186,18.563,7.109,22.909c22.578,12.184,37.985,34.13,42.124,60.221
																			C224.149,300.844,224.149,300.841,224.152,300.838z"/>
                                                        </symbol>
                                                    </svg>
                                                    <svg class="icon" viewBox="0 0 44 33">
                                                        <use xlink:href="#googlewallet" x="0%" y="0%"></use>
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
            <script>
                jQuery(document).ready(function () {
                    $('.galley-image').magnificPopup({
                        type: 'image',
                        delegate: 'a',
                        gallery: {
                            enabled: true,
                            navigateByImgClick: true
                        }
                    });
                });
            </script>
        </div>
    </div>
</div>
<a id="slidetop" href="#top" title="top">top</a>
<div id="shopify-section-newsletterpopup" class="shopify-section newsletter-popup">
    <div class="modal fade" id="newsletterPopup" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content popup-bg-color">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="valign-wrapper image-left">
                        <div class="col-md-6 popup-image">
                            <img
                                    src="/s/files/1/0091/8509/9831/files/2_f1723d13-3869-4af5-8c00-1681e97c7d32_500x500.png?v=<?php echo VER; ?>"
                                    data-widths="[500]"
                                    data-sizes="auto"
                                    alt="files/2_f1723d13-3869-4af5-8c00-1681e97c7d32.png">
                        </div>
                        <div class="col-md-6 col-sm-12 popup-text popup-text-right">
                            <h3 class="popup-title">SUBSCRIBE AND GET DISCOUNT!</h3>
                            <p class="popup-sub-title">Subscribe to the newsletter to receive updates about new products.</p>
                            <form method="post" action="/contact#contact_form" id="contact_form" accept-charset="UTF-8" class="contact-form">
                                <input type="hidden" name="form_type" value="customer"/><input type="hidden" name="utf8" value="✓"/>
                                <div class="input-group">
                                    <input type="hidden" name="contact[tags]" value="newsletter">
                                    <input type="email"
                                           name="contact[email]"
                                           id="Email"
                                           class="input-group__field newsletter__input"
                                           value=""
                                           placeholder="Enter your email"
                                           autocapitalize="off">
                                    <span class="input-group__btn">
												<button type="submit" class="btn newsletter__submit" name="commit" id="Subscribe">
												<span class="newsletter__submit-text--large hidden-xs-down">Subscribe</span>
												<span class="newsletter__submit-text--large hidden-xs-up">Go</span>
												</button>
												</span>
                                </div>
                            </form>
                            <div class="follow-us">
                                <div id="social-icon-container" class="social-icon-inner">
                                    <div class="social-media-blocks">
                                        <div class="social-icon-inner">
                                            <div class="header-social">
                                                <ul class="list--inline site-footer__social-icons social-icons">
                                                    <li class="facebook">
                                                        <a class="social-icons__link" href="/" title="Robotic Sectioned Shopify Theme on Facebook" target="_blank">
                                                            <i class="fa fa-facebook" aria-hidden="true"></i>
                                                            <span class="icon__-text">Facebook</span>
                                                        </a>
                                                    </li>
                                                    <li class="twitter">
                                                        <a class="social-icons__link" href="/" title="Robotic Sectioned Shopify Theme on Twitter" target="_blank">
                                                            <i class="fa fa-twitter" aria-hidden="true"></i>
                                                            <span class="icon__-text">Twitter</span>
                                                        </a>
                                                    </li>
                                                    <li class="pinterest">
                                                        <a class="social-icons__link" href="/" title="Robotic Sectioned Shopify Theme on Pinterest" target="_blank">
                                                            <i class="fa fa-pinterest-p" aria-hidden="true"></i>
                                                            <span class="icon__-text">Pinterest</span>
                                                        </a>
                                                    </li>
                                                    <li class="instagram">
                                                        <a class="social-icons__link" href="/" title="Robotic Sectioned Shopify Theme on Instagram" target="_blank">
                                                            <i class="fa fa-instagram" aria-hidden="true"></i>
                                                            <span class="icon__-text">Instagram</span>
                                                        </a>
                                                    </li>
                                                    <li class="tumblr">
                                                        <a class="social-icons__link" href="/" title="Robotic Sectioned Shopify Theme on Tumblr" target="_blank">
                                                            <i class="fa fa-tumblr" aria-hidden="true"></i>
                                                            <span class="icon__-text">Tumblr</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="dont-show">
                                <label>
                                    <input class="dono-show-check" type="checkbox">
                                    <span>Don&#39;t show again</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style type="text/css">
        .newsletter-popup .popup-bg-image {
            background-image: url(//cdn.shopify.com/s/files/1/0091/8509/9831/files/2_f1723d13-3869-4af5-8c00-1681e97c7d32.png?v=<?php echo VER;?>);
        }

        .newsletter-popup .popup-bg-color {
            background-color: #f3f5f7;
        }

        .newsletter-popup .modal-content .modal-body .popup-text,
        .newsletter-popup .modal-content .modal-header .close {
            color: #000000;
        }

        @media (max-width: 767px) {
            .newsletter-popup .modal-content.popup-bg-image {
                background-image: none !important;
            }
        }
    </style>
</div>
<div id="shopify-section-cookieconsent" class="shopify-section cookie-consent">
    <div id="cookieconsent" style="display:none" class="position-left">
        <div class="message">
            <p>This is a cookie consent dialog which comes free of cost with the theme! You can use it if you want or disable it.</p>
        </div>
        <div class="text-center">
            <a class="btn btn-primary cookieconsent-btn" href="javascript:void(0);">
                Got it!
            </a>
        </div>
    </div>
    <style>
        #cookieconsent {
            position: fixed;
            bottom: 0;
            background: rgba(0, 0, 0, 0.9);
            color: #fff;
            padding: 25px 10px;
            z-index: 98;
            left: 0;
            right: 0;
            bottom: 0;
        }

        #cookieconsent.position-left {
            width: 30%;
            left: 15px;
            right: auto;
            bottom: 15px;
        }

        #cookieconsent.position-right {
            width: 30%;
            left: auto;
            right: 15px;
            bottom: 15px;
        }

        #cookieconsent .message p {
            text-align: center;
            color: #fff;
            margin-bottom: 10px;
        }

        #cookieconsent .message a {
            color: #ffffff;
            text-decoration: underline;
        }

        #cookieconsent .btn {
            color: #000000;
            background-color: #ffffff;
            border-color: #ffffff;
        }

        @media (max-width: 767px) {
            #cookieconsent.position-left, #cookieconsent.position-right {
                width: 100%;
                left: 0;
                right: 0px;
                bottom: 0px;
            }
        }
    </style>
</div>
<a href="https://chat.zalo.me/?phone=<?php echo $options['zalo']; ?>" class="zalo-link" target="_blank" rel="noopener noreferrer">
    <div id="fcta-zalo-tracking" class="fcta-zalo-mess">
        <span id="fcta-zalo-tracking">Chat hỗ trợ</span>
    </div>
    <div class="fcta-zalo-vi-tri-nut">
        <div id="fcta-zalo-tracking" class="fcta-zalo-nen-nut">
            <div id="fcta-zalo-tracking" class="fcta-zalo-ben-trong-nut">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 460.1 436.6">
                    <path fill="currentColor" class="st0" d="M82.6 380.9c-1.8-.8-3.1-1.7-1-3.5 1.3-1 2.7-1.9 4.1-2.8 13.1-8.5 25.4-17.8 33.5-31.5 6.8-11.4 5.7-18.1-2.8-26.5C69 269.2 48.2 212.5 58.6 145.5 64.5 107.7 81.8 75 107 46.6c15.2-17.2 33.3-31.1 53.1-42.7 1.2-.7 2.9-.9 3.1-2.7-.4-1-1.1-.7-1.7-.7-33.7 0-67.4-.7-101 .2C28.3 1.7.5 26.6.6 62.3c.2 104.3 0 208.6 0 313 0 32.4 24.7 59.5 57 60.7 27.3 1.1 54.6.2 82 .1 2 .1 4 .2 6 .2H290c36 0 72 .2 108 0 33.4 0 60.5-27 60.5-60.3v-.6-58.5c0-1.4.5-2.9-.4-4.4-1.8.1-2.5 1.6-3.5 2.6-19.4 19.5-42.3 35.2-67.4 46.3-61.5 27.1-124.1 29-187.6 7.2-5.5-2-11.5-2.2-17.2-.8-8.4 2.1-16.7 4.6-25 7.1-24.4 7.6-49.3 11-74.8 6zm72.5-168.5c1.7-2.2 2.6-3.5 3.6-4.8 13.1-16.6 26.2-33.2 39.3-49.9 3.8-4.8 7.6-9.7 10-15.5 2.8-6.6-.2-12.8-7-15.2-3-.9-6.2-1.3-9.4-1.1-17.8-.1-35.7-.1-53.5 0-2.5 0-5 .3-7.4.9-5.6 1.4-9 7.1-7.6 12.8 1 3.8 4 6.8 7.8 7.7 2.4.6 4.9.9 7.4.8 10.8.1 21.7 0 32.5.1 1.2 0 2.7-.8 3.6 1-.9 1.2-1.8 2.4-2.7 3.5-15.5 19.6-30.9 39.3-46.4 58.9-3.8 4.9-5.8 10.3-3 16.3s8.5 7.1 14.3 7.5c4.6.3 9.3.1 14 .1 16.2 0 32.3.1 48.5-.1 8.6-.1 13.2-5.3 12.3-13.3-.7-6.3-5-9.6-13-9.7-14.1-.1-28.2 0-43.3 0zm116-52.6c-12.5-10.9-26.3-11.6-39.8-3.6-16.4 9.6-22.4 25.3-20.4 43.5 1.9 17 9.3 30.9 27.1 36.6 11.1 3.6 21.4 2.3 30.5-5.1 2.4-1.9 3.1-1.5 4.8.6 3.3 4.2 9 5.8 14 3.9 5-1.5 8.3-6.1 8.3-11.3.1-20 .2-40 0-60-.1-8-7.6-13.1-15.4-11.5-4.3.9-6.7 3.8-9.1 6.9zm69.3 37.1c-.4 25 20.3 43.9 46.3 41.3 23.9-2.4 39.4-20.3 38.6-45.6-.8-25-19.4-42.1-44.9-41.3-23.9.7-40.8 19.9-40 45.6zm-8.8-19.9c0-15.7.1-31.3 0-47 0-8-5.1-13-12.7-12.9-7.4.1-12.3 5.1-12.4 12.8-.1 4.7 0 9.3 0 14v79.5c0 6.2 3.8 11.6 8.8 12.9 6.9 1.9 14-2.2 15.8-9.1.3-1.2.5-2.4.4-3.7.2-15.5.1-31 .1-46.5z"></path>
                </svg>
            </div>
            <div id="fcta-zalo-tracking" class="fcta-zalo-text">Chat ngay</div>
        </div>
    </div>
</a>
</body>
</html>