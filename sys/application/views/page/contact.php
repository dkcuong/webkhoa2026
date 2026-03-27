<?php
include_once dirname(FCPATH) . '/data/connect.php';
global $link;
if (!empty($_POST)) {
	foreach($_POST['value'] as $code=>$value){
		$value = str_replace(["'", '"'], "`", $value);
		$query = "UPDATE tbl_option SET `value`='" . $value . "' WHERE `code`='" . $code."'";
		$result = mysqli_query($link, $query);
	}
    die("<script>alert('Cập nhật thành công!');window.location='/sys/?p=contact';</script>");
}
$query = "SELECT * FROM tbl_option WHERE `code` IN ('phone1','phone2','email','address','facebook','zalo')";
$result = mysqli_query($link, $query);
$rows=[];
while($row=mysqli_fetch_assoc($result)){
	$rows[]=$row;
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
	
    textarea {
        display: block;
        width: 100%;
        height: 60px;
    }
</style>
<form method='POST'>
	<table>
		<?php foreach($rows as $row){?>
		<tr>
			<td style='width:200px;font-weight:bold'><?php echo $row['name'];?></td>
			<td>
				<textarea name='value[<?php echo $row['code'];?>]'><?php echo $row['value'];?></textarea>
			</td>
		</tr>
		<?php }?>
	</table>
	<br><br>
	<input type='submit' value='Lưu thay đổi' />
</form>