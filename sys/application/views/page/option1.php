<?php
include_once dirname(FCPATH) . '/data/connect.php';
$code=$_GET['code']??'about_us';
global $link;
if (!empty($_POST)) {
	$value=$_POST['value'];
	$value = str_replace(["'", '"'], "`", $value);
	$query = "UPDATE tbl_option SET `value`='" . $value . "' WHERE `code`='" . $code."'";
	$result = mysqli_query($link, $query);
    die("<script>alert('Cập nhật thành công!');window.location='/sys/?p=option".($code=='about_us'?1:2)."';</script>");
}
$query = "SELECT * FROM tbl_option WHERE `code`='" . $code."'";
$result = mysqli_query($link, $query);
$row = mysqli_fetch_assoc($result);
?>
<style>
    body {
        font-family: Arial;
        overflow-y: scroll
    }
    textarea {
        display: block;
        width: 100%;
        height: 500px;
    }
</style>
<form method='POST'>
	<textarea name='value'><?php echo $row['value'];?></textarea>
	<br><br>
	<input type='submit' value='Lưu thay đổi' />
</form>