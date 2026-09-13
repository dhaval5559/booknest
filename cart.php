<?php
session_start(); require_once 'config/database.php';
if(!isset($_SESSION['user_id'])) { header('Location:login.php'); exit; }
$uid=(int)$_SESSION['user_id'];

if(isset($_GET['add'])) {
  $bid=(int)$_GET['add'];
  $r=mysqli_query($conn,"SELECT stock FROM books WHERE id=$bid");
  $b=$r?mysqli_fetch_assoc($r):null;
  if($b && $b['stock']>0){
    $x=mysqli_query($conn,"SELECT id,quantity FROM cart WHERE user_id=$uid AND book_id=$bid");
    if(mysqli_num_rows($x)){
      $row=mysqli_fetch_assoc($x);
      $n=min((int)$b['stock'],(int)$row['quantity']+1);
      mysqli_query($conn,"UPDATE cart SET quantity=$n WHERE id=".(int)$row['id']);
    } else {
      mysqli_query($conn,"INSERT INTO cart(user_id,book_id,quantity) VALUES($uid,$bid,1)");
    }
  }
  header('Location:cart.php'); exit;
}

if(isset($_GET['remove'])) {
  $id=(int)$_GET['remove'];
  mysqli_query($conn,"DELETE FROM cart WHERE id=$id AND user_id=$uid");
  header('Location:cart.php'); exit;
}

$items=mysqli_query($conn,"SELECT c.id cart_id,c.quantity,b.* FROM cart c JOIN books b ON b.id=c.book_id WHERE c.user_id=$uid");
$total=0; $rows=[];
while($x=mysqli_fetch_assoc($items)){
  $x['subtotal']=$x['price']*$x['quantity'];
  $total+=$x['subtotal'];
  $rows[]=$x;
}
$pageTitle='Cart'; include 'includes/header.php';
?>
<section class="section">
  <div class="sectionhead">
    <div><h1>Shopping Cart</h1><p class="section-intro">Review your books before checkout.</p></div>
    <a class="btn secondary-btn" href="books.php">Continue Shopping</a>
  </div>

  <?php if(!$rows): ?>
    <div class="card empty">Your cart is empty. <a href="books.php">Browse books</a></div>
  <?php else: ?>
    <div class="cartlist">
      <?php foreach($rows as $x): ?>
        <div class="cartitem card">
          <div class="cartbook">
            <div class="cartcover">
              <?php if(!empty($x['image']) && file_exists(__DIR__.'/'.$x['image'])): ?>
                <img src="<?=htmlspecialchars($x['image'])?>" alt="<?=htmlspecialchars($x['title'])?>">
              <?php else: ?>
                <span><?=htmlspecialchars(strtoupper(substr($x['title'],0,1)))?></span>
              <?php endif; ?>
            </div>
            <div>
              <h3><?=htmlspecialchars($x['title'])?></h3>
              <p>by <?=htmlspecialchars($x['author'])?></p>
              <small>₹<?=number_format($x['price'],2)?> each</small>
            </div>
          </div>
          <span class="qty-badge">Qty: <?= (int)$x['quantity'] ?></span>
          <strong class="cart-subtotal">₹<?=number_format($x['subtotal'],2)?></strong>
          <a class="danger remove-link" href="cart.php?remove=<?=$x['cart_id']?>" onclick="return confirm('Remove this book from cart?')">Remove</a>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="summary card">
      <span>Order Total</span>
      <h2>₹<?=number_format($total,2)?></h2>
      <a class="btn" href="checkout.php">Proceed to Checkout →</a>
    </div>
  <?php endif; ?>
</section>
<?php include 'includes/footer.php'; ?>
