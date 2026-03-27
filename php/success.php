<?php
function page($data, $config)
{
    ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link href="/css/cart.css?v=<?php echo VER; ?>" rel="stylesheet" type="text/css" media="all">
    <div class="container payment-form py-5">
        <div class="row">
            <div class="col-md-12">
                <div class="bg-l p-5">
                    <div class="heading h1 mt-0 mb-4 text-primary font-weight-bold">Đặt hàng thành công</div>
                    <p class="font-weight-bold">Chúc mừng quý khách đã đặt hàng thành công.</p>
                    <p>Cảm ơn quý khách hàng!</p>
                    <p>ID đơn hàng: <span class="font-weight-bold text-danger"><?php echo $_GET['id']; ?></span></p>
                    <p><a href="/" class="bg-primary i-button"><i class="fa fa-arrow-left"></i> Quay về trang chủ</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <?php
}