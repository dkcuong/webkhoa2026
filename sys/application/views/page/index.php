<?php
$index = [
    ['order', 'Đơn hàng'],
    ['product', 'Sản phẩm'],
    ['option1', 'Giới thiệu'],
    ['option2', 'Câu hỏi thường gặp'],
    ['contact', 'Thông tin liên hệ'],
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>SYSTEM</title>
    <style>
        body {
            overflow: hidden;
            font-family: monospace;
            font-size: 12px;
            margin: 0;
        }

        body > table {
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            border: 0;
            border-spacing: 0
        }

        body > table td {
            vertical-align: top
        }

        #left {
            width: 138px;
        }

        #left a {
            padding: 4px 6px;
            text-decoration: none;
            display: block
        }

        #left a.active,#left a:hover {
            background: blue;
            color: white;
        }

        #right {
            border-left: 1px solid rgb(203, 203, 203);
        }

        #right iframe {
            width: 100%;
            height: 100%;
            border: 0
        }
    </style>
</head>
<body>
<table>
    <tr>
        <td id='left'>
            <?php foreach ($index as $v) { ?>
                <a target='content' anchor="<?php echo $v[0]; ?>" href='/sys/?p=<?php echo $v[0]; ?>'><?php echo $v[1]; ?></a>
            <?php } ?>
        </td>
        <td id='right'>
            <iframe id="content" name='content'></iframe>
        </td>
    </tr>
</table>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function(){
	let hash = location.hash.replace('#', '');
    if (hash){
        $('#content').attr('src', '/sys/?p=' + hash);
		$("#left a[anchor='"+hash+"']").addClass('active');
	}
    $("#left a").click(function () {
		$("#left a").removeClass('active');
		$(this).addClass('active');
		window.location.hash = $(this).attr("anchor");
    });
})
</script>
</body>
</html>