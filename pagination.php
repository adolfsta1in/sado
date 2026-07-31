<?php
require_once('connect.php');
$perpage = 2;
if (isset($_GET['page']) & !empty($_GET['page'])) {
	$curpage = $_GET['page'];
} else {
	$curpage = 1;
}
$start = ($curpage * $perpage) - $perpage;
$PageSql = "SELECT * FROM `singers`";
$pageres = mysqli_query($connection, $PageSql);
$totalres = mysqli_num_rows($pageres);

$endpage = ceil($totalres / $perpage);
$startpage = 1;
$nextpage = $curpage + 1;
$previouspage = $curpage - 1;

$ReadSql = "SELECT * FROM `singers` LIMIT $start, $perpage";
$res = mysqli_query($connection, $ReadSql);
?>
<!DOCTYPE html>
<html>

<head>
	
	<link rel="stylesheet" href="./css/pagination.css">

</head>

<body>


		<div class="pagination">
			<!-- First page button -->
			<?php if ($curpage != $startpage) { ?>
					<a href="?page=<?php echo $startpage ?>">Первая</a>
			<?php } ?>
			<!-- Previous button -->
			<?php if ($curpage >= 2) { ?>
					<a href="?page=<?php echo $previouspage ?>">&laquo;</a>
			<?php } ?>
			<!-- Number of the Previous button -->
			<?php if ($curpage >= 2) { ?>
					<a href="?page=<?php echo $previouspage ?>"><?php echo $previouspage ?></a>
			<?php } ?>
			<!-- Current button -->
				<a class="active" href="?page=<?php echo $curpage ?>"><?php echo $curpage ?></a>
			<!-- Last Page buetton -->
			<?php if ($curpage != $endpage) { ?>
					<a href="?page=<?php echo $nextpage ?>"><?php echo $nextpage ?></a>
					<a href="?page=<?php echo $nextpage ?>">&raquo;</a>
					<a href="?page=<?php echo $endpage ?>">Последняя</a>
			<?php } ?>
		</div>
	
</body>

</html>