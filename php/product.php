<?php function page($data, $config)
{
    $productId = $data['productId'];
    $product = $config['products'][$productId];
    $categoryName = $product['category'];
    $vendorName = $product['vendor'];
    $categoryId = $product['c_id'];
    $vendorId = $product['v_id'];
    ?>
    <link href="/css/product.css?v=<?php echo VER; ?>" rel="stylesheet" type="text/css" media="all">
    <script src="/js/product.js?v=<?php echo VER; ?>" type="text/javascript"></script>
    <div id="shopify-section-template--14206969970743__banner" class="shopify-section">
        <div class="collection-hero">
            <h1 class="collection-title">
                <a href="/danh-muc/<?php echo alias($categoryName) . '-' . $categoryId ?>"><?php echo $categoryName; ?></a>
                <?php if ($vendorName) { ?>
                    > <a href="/danh-muc/<?php echo alias($categoryName) . '-' . $categoryId ?>/<?php echo alias($vendorName) . '-' . $vendorId ?>"><?php echo $vendorName; ?></a>
                <?php } ?>
            </h1>
        </div>
    </div>
    <div class="product">
        <div class="row">
            <div class="img col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <img src="<?php echo $product['image1']; ?>"/>
            </div>
            <div class="right col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <h1 class="title"><?php echo $product['name']; ?></h1>
                <div class="sku">SKU : <b><?php echo $product['sku']; ?></b></div>
                <div class="div"></div>
                <div class="price"><?php echo $product['price']; ?></div>
                <div class="vendor">Hãng : <b><?php echo $product['vendor']; ?></b></div>
                <div class="category">Danh mục : <b><?php echo $product['category']; ?></b></div>
                <div class="div"></div>
                <div class="div-add-to-cart clearfix">
                    <form method="POST" action="/gio-hang">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>"/>
                        <div class="top">Số lượng</div>
                        <div class="quantity">
                            <button class="l">-</button>
                            <input readonly="readonly" type="text" value="1" name="qty"/>
                            <button class="r">+</button>
                        </div>
                        <button class="btn add-to-cart" type="submit" name="action" value="add-to-cart">Thêm vào giỏ hàng</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="tabs col-12">
                <div class="head clearfix">
                    <div class="tab active" data-index="0">Thông tin sản phẩm</div>
                    <div class="tab" data-index="1">Thông số kĩ thuật</div>
                </div>
                <div class="body">
                    <div class="content active"><?php echo nl2br($product['note1']); ?></div>
                    <div class="content"><?php echo nl2br($product['note2']); ?></div>
                </div>
            </div>
        </div>
    </div>
    <?php
}
