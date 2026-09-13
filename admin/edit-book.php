<?php
session_start(); require_once '../config/database.php';
if(($_SESSION['role']??'')!=='admin'){ header('Location:../login.php'); exit; }
$id=(int)($_GET['id']??0);$r=mysqli_query($conn,"SELECT * FROM books WHERE id=$id");$b=$r?mysqli_fetch_assoc($r):null;if(!$b){header('Location:books.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $title=trim($_POST['title']??'');$author=trim($_POST['author']??'');$cat=(int)($_POST['category']??0);$price=(float)($_POST['price']??0);$stock=(int)($_POST['stock']??0);$desc=trim($_POST['description']??'');
 $image=$b['image']??'';
 if($title===''||$author===''||$price<0||$stock<0)$error='Please enter valid details.';
 if(!$error && isset($_FILES['image']) && $_FILES['image']['error']!==UPLOAD_ERR_NO_FILE){
   $allowed=['jpg','jpeg','png','webp'];$ext=strtolower(pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION));
   if(!in_array($ext,$allowed)||$_FILES['image']['size']>3*1024*1024)$error='Image must be JPG, PNG or WEBP and under 3MB.';
   else{$name=uniqid('book_',true).'.'.$ext;$target=__DIR__.'/../uploads/books/'.$name;if(move_uploaded_file($_FILES['image']['tmp_name'],$target)){$old=$image;$image='uploads/books/'.$name;if($old && file_exists(__DIR__.'/../'.$old))@unlink(__DIR__.'/../'.$old);}else $error='Could not upload image.';}
 }
 if(!$error){$t=mysqli_real_escape_string($conn,$title);$a=mysqli_real_escape_string($conn,$author);$d=mysqli_real_escape_string($conn,$desc);$im=mysqli_real_escape_string($conn,$image);mysqli_query($conn,"UPDATE books SET title='$t',author='$a',category_id=$cat,price=$price,stock=$stock,description='$d',image='$im' WHERE id=$id");header('Location:books.php');exit;}
}
$cats=mysqli_query($conn,"SELECT * FROM categories ORDER BY name");$pageTitle='Edit Book';include '../includes/header.php';
?>
<section class="auth section"><div class="form card"><h1>Edit Book</h1><?php if($error):?><div class="alert error"><?=htmlspecialchars($error)?></div><?php endif;?><form method="post" enctype="multipart/form-data"><label>Title</label><input name="title" value="<?=htmlspecialchars($b['title'])?>" required><label>Author</label><input name="author" value="<?=htmlspecialchars($b['author'])?>" required><label>Category</label><select name="category"><?php while($c=mysqli_fetch_assoc($cats)):?><option value="<?=$c['id']?>" <?=$b['category_id']==$c['id']?'selected':''?>><?=htmlspecialchars($c['name'])?></option><?php endwhile;?></select><label>Price</label><input type="number" step="0.01" min="0" name="price" value="<?=$b['price']?>" required><label>Stock</label><input type="number" min="0" name="stock" value="<?=$b['stock']?>" required><?php if(!empty($b['image'])):?><div class="cover" style="height:180px"><img src="../<?=htmlspecialchars($b['image'])?>" alt="Current cover"></div><?php endif;?><label>Replace Book Cover</label><input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"><small class="small">Leave empty to keep current image.</small><label>Description</label><textarea name="description"><?=htmlspecialchars($b['description'])?></textarea><button class="btn">Update Book</button></form></div></section>
<?php include '../includes/footer.php'; ?>
