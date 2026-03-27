<?php function page($data,$config)
{
    $categoryId = $data['categoryId'];
    $vendorId = $data['vendorId'];
    $categoryName = $data['categoryName'];
    $vendorName = $data['vendorName'];
    $configProducts = $config['products'];
    $products=[];
    foreach ($configProducts as $product){
        if($vendorName=="") {
            if ($product['c_id'] == $categoryId)
                $products[] = $product;
        }else {
            if ($product['c_id'] == $categoryId && $product['v_id'] == $vendorId)
                $products[] = $product;
        }
    }
    ?>
    <link href="/css/category.css?v=<?php echo VER; ?>" rel="stylesheet" type="text/css" media="all">
    <div id="shopify-section-template--14206969970743__banner" class="shopify-section">
        <div class="collection-hero">
            <h1 class="collection-title">
                <a href="/danh-muc/<?php echo alias($categoryName) . '-' . $categoryId?>"><?php echo $categoryName;?></a>
                <?php if($vendorName){?>
                > <a href="/danh-muc/<?php echo alias($categoryName) . '-' . $categoryId?>/<?php echo alias($vendorName) . '-' . $vendorId?>"><?php echo $vendorName; ?></a>
                <?php }?>
            </h1>
            <div class="rte collection-description">
                (<?php echo count($products);?> sản phẩm)
            </div>
            <!--<img data-src="//cdn.shopify.com/s/files/1/0091/8509/9831/collections/category-banner_b004bf23-f9ac-4747-a00a-475d190abc9a.png?v=1562389603" alt="Computer" class=" lazyloaded" src="//cdn.shopify.com/s/files/1/0091/8509/9831/collections/category-banner_b004bf23-f9ac-4747-a00a-475d190abc9a.png?v=1562389603">-->
        </div>
    </div>
    <div id="shopify-section-template--14206969970743__product-grid" class="shopify-section collection-grid-section">
        <div class="grid grid--uniform grid--view-items products-display bestproductblock product-items">
            <?php foreach ($products as $product) { ?>
                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6 item grid__item grid__item--Ishi_right_sidebar">
                    <div class="grid-view-item">
                        <div class="grid-view-item__link grid-view-item__image-container">
                            <div class="grid-view-item__image-wrapper js">
                                <a href="<?php echo '/san-pham/' . $product['alias'] . '-' . $product['id']; ?>">
                                    <div class="image-inner">
                                        <div class="reveal">
                                            <img class="grid-view-item__image lazyload  main-img " src="<?php echo $product['image1']; ?>" alt="<?php echo $product['name']; ?>">
                                            <!--<img class="extra-img" src="<?php echo $product['image2']; ?>" alt="<?php echo $product['name']; ?>">-->
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="product-description">
                                <div class="product-detail">
                                    <a href="<?php echo '/san-pham/' . $product['alias'] . '-' . $product['id']; ?>">
                                        <div class="h4 grid-view-item__title"><?php echo $product['name']; ?></div>
                                    </a>
                                </div>
                                <div class="grid-view-item__meta">
                                    <span class="visually-hidden">Regular price</span>
                                    <div class="product-price__price product-price__sale">
                                        <span class="qv-regularprice is-bold"> <?php echo $product['price'];?> </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <?php
}
