<?php function page($data,$config)
{
    $segment = $data['segment'];
    $title = $data['title'];
	$content = $data['content'];
    ?>
    <link href="/css/option.css?v=<?php echo VER; ?>" rel="stylesheet" type="text/css" media="all">
    <div id="shopify-section-template--14206969970743__banner" class="shopify-section">
        <div class="collection-hero">
            <h1 class="collection-title">
                <a href="/<?php echo $segment; ?>"><?php echo $title; ?></a>
            </h1>
        </div>
    </div>
    <div>
        <?php echo nl2br($content);?>
    </div>
    <?php
}
