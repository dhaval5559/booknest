<?php
session_start(); require_once '../config/database.php';
if(($_SESSION['role']??'')!=='admin'){ header('Location:../login.php'); exit; }
if(isset($_GET['delete'])){ $id=(int)$_GET['delete']; $old=mysqli_fetch_assoc(mysqli_query($conn,"SELECT image FROM books WHERE id=$id")); mysqli_query($conn,"DELETE FROM books WHERE id=$id"); if(!empty($old['image']) && file_exists(__DIR__.'/../'.$old['image'])) @unlink(__DIR__.'/../'.$old['image']); header('Location:books.php'); exit; }
$books=mysqli_query($conn,"SELECT b.*,c.name category FROM books b LEFT JOIN categories c ON c.id=b.category_id ORDER BY b.id DESC");
$pageTitle='Manage Books'; include '../includes/header.php';
?>
<section class="section"><div class="sectionhead"><div><h1>Manage Books</h1><p class="section-intro">Add, edit, cover-upload and manage your catalogue.</p></div><a class="btn" href="add-book.php">+ Add Book</a></div>
<div class="tablewrap card"><table><tr><th>Cover</th><th>ID</th><th>Title</th><th>Author</th><th>Category</th><th>Price</th><th>Stock</th><th>Action</th></tr>
<?php while($b=mysqli_fetch_assoc($books)):?><tr><td><?php if(!empty($b['image'])):?><img class="admin-thumb" src="../<?=htmlspecialchars($b['image'])?>" alt=""><?php else:?><span class="admin-thumb fallback"><?=htmlspecialchars(strtoupper(substr($b['title'],0,1)))?></span><?php endif;?></td><td><?=$b['id']?></td><td><?=htmlspecialchars($b['title'])?></td><td><?=htmlspecialchars($b['author'])?></td><td><?=htmlspecialchars($b['category']??'General')?></td><td>₹<?=number_format($b['price'],2)?></td><td><?=$b['stock']?></td><td><a href="edit-book.php?id=<?=$b['id']?>">Edit</a> | <a class="danger" onclick="return confirm('Delete this book?')" href="books.php?delete=<?=$b['id']?>">Delete</a></td></tr><?php endwhile;?></table></div></section>
<?php include '../includes/footer.php'; ?>
