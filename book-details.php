<?php
require_once 'config/database.php'; session_start();
$id=(int)($_GET['id']??0);
$r=mysqli_query($conn,"SELECT b.*, c.name category FROM books b LEFT JOIN categories c ON c.id=b.category_id WHERE b.id=$id");
$b=$r?mysqli_fetch_assoc($r):null;
$pageTitle=$b?$b['title']:'Book'; include 'includes/header.php';
?>
<section class="section">
<?php if(!$b): ?><div class="alert error">Book not found.</div>
<?php else: ?>
<div class="detail card"><div class="cover big"><?php if(!empty($b['image']) && file_exists(__DIR__.'/'.$b['image'])): ?><img src="<?=htmlspecialchars($b['image'])?>" alt="<?=htmlspecialchars($b['title'])?>"><?php else: ?><span><?=htmlspecialchars(strtoupper(substr($b['title'],0,1)))?></span><?php endif; ?></div>
<div><span class="small"><?=htmlspecialchars($b['category']??'General')?></span><h1><?=htmlspecialchars($b['title'])?></h1>
<h3>Author: <?=htmlspecialchars($b['author'])?></h3><p><?=nl2br(htmlspecialchars($b['description']))?></p>
<h2>₹<?=number_format($b['price'],2)?></h2><p>Stock: <?=$b['stock']?></p>
<?php if($b['stock']>0): ?><a class="btn" href="cart.php?add=<?=$b['id']?>">Add to Cart</a><?php endif; ?></div></div>
<?php endif; ?></section>
<?php include 'includes/footer.php'; ?>