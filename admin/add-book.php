<?php
session_start(); require_once '../config/database.php';
if(($_SESSION['role']??'')!=='admin'){ header('Location:../login.php'); exit; }
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $title=trim($_POST['title']??'');$author=trim($_POST['author']??'');$cat=(int)($_POST['category']??0);$price=(float)($_POST['price']??0);$stock=(int)($_POST['stock']??0);$desc=trim($_POST['description']??'');
 if($title===''||$author===''||$price<0||$stock<0){$error='Please enter valid details.';}
 else {
   $image='';
   if(isset($_FILES['image']) && $_FILES['image']['error']!==UPLOAD_ERR_NO_FILE){
     $allowed=['jpg','jpeg','png','webp']; $ext=strtolower(pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION));
     if(!in_array($ext,$allowed) || $_FILES['image']['size']>3*1024*1024){$error='Image must be JPG, PNG or WEBP and under 3MB.';}
     else { $name=uniqid('book_',true).'.'.$ext; $target=__DIR__.'/../uploads/books/'.$name; if(move_uploaded_file($_FILES['image']['tmp_name'],$target)) $image='uploads/books/'.$name; else $error='Could not upload image.'; }
   }
   if($error===''){
     $t=mysqli_real_escape_string($conn,$title);$a=mysqli_real_escape_string($conn,$author);$d=mysqli_real_escape_string($conn,$desc);$im=mysqli_real_escape_string($conn,$image);
     mysqli_query($conn,"INSERT INTO books(title,author,category_id,price,description,image,stock) VALUES('$t','$a',$cat,$price,'$d','$im',$stock)");
     header('Location:books.php');exit;
   }
 }
}
$cats=mysqli_query($conn,"SELECT * FROM categories ORDER BY name");$pageTitle='Add Book';include '../includes/header.php';
?>
<section class="auth section"><div class="form card"><h1>Add Book</h1><?php if($error):?><div class="alert error"><?=htmlspecialchars($error)?></div><?php endif;?>
<form method="post" enctype="multipart/form-data"><label>Title</label><input name="title" required><label>Author</label><input name="author" required><label>Category</label><select name="category"><?php while($c=mysqli_fetch_assoc($cats)):?><option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option><?php endwhile;?></select><label>Price</label><input type="number" step="0.01" min="0" name="price" required><label>Stock</label><input type="number" min="0" name="stock" required><label>Book Cover</label><input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"><small class="small">JPG/PNG/WEBP • max 3MB</small><label>Description</label><textarea name="description"></textarea><button class="btn">Save Book</button></form></div></section>
<?php include '../includes/footer.php'; ?>
