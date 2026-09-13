<?php
$pageTitle='Books'; include 'includes/header.php';
$q = trim($_GET['q'] ?? '');
$cat = (int)($_GET['category'] ?? 0);
$where=[];
if($q!=='') { $safe=mysqli_real_escape_string($conn,$q); $where[]="(b.title LIKE '%$safe%' OR b.author LIKE '%$safe%')"; }
if($cat>0) $where[]="b.category_id=$cat";
$sql="SELECT b.*, c.name category FROM books b LEFT JOIN categories c ON c.id=b.category_id";
if($where) $sql.=" WHERE ".implode(" AND ",$where);
$sql.=" ORDER BY b.id DESC";
$books=mysqli_query($conn,$sql);
$cats=mysqli_query($conn,"SELECT * FROM categories ORDER BY name");
?>
<section class="section">
<h1>All Books</h1>
<form class="search" method="get">
  <input name="q" value="<?=htmlspecialchars($q)?>" placeholder="Search by title or author">
  <select name="category"><option value="0">All categories</option>
  <?php while($c=mysqli_fetch_assoc($cats)): ?><option value="<?=$c['id']?>" <?=$cat==$c['id']?'selected':''?>><?=htmlspecialchars($c['name'])?></option><?php endwhile; ?>
  </select>
  <button class="btn">Search</button>
</form>
<div class="grid books">
<?php while($b=mysqli_fetch_assoc($books)): ?>
<div class="book card">
  <div class="cover"><?php if(!empty($b['image']) && file_exists(__DIR__.'/'.$b['image'])): ?><img src="<?=htmlspecialchars($b['image'])?>" alt="<?=htmlspecialchars($b['title'])?>"><?php else: ?><span><?=htmlspecialchars(strtoupper(substr($b['title'],0,1)))?></span><?php endif; ?></div>
  <span class="small"><?=htmlspecialchars($b['category']??'General')?></span>
  <h3><?=htmlspecialchars($b['title'])?></h3>
  <p>by <?=htmlspecialchars($b['author'])?></p>
  <strong>₹<?=number_format($b['price'],2)?></strong>
  <div class="actions"><a class="btn smallbtn" href="book-details.php?id=<?=$b['id']?>">Details</a>
  <?php if($b['stock']>0): ?><a class="btn" href="cart.php?add=<?=$b['id']?>">Add to Cart</a><?php else: ?><span class="out">Out of stock</span><?php endif; ?></div>
</div>
<?php endwhile; ?>
</div>
</section>
<?php include 'includes/footer.php'; ?>