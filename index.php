<?php $pageTitle='Home'; include 'includes/header.php'; 
$featured=mysqli_query($conn,"SELECT b.*, c.name category FROM books b LEFT JOIN categories c ON c.id=b.category_id ORDER BY b.id DESC LIMIT 5");
?>
<section class="hero">
  <div>
    <span class="badge">📖 Student-friendly book store</span>
    <h1>Books that help you learn, build & grow.</h1>
    <p>Discover programming, database, web development, computer science and inspiring reads — all in one simple place.</p>
    <a class="btn" href="books.php">Browse Books →</a>
  </div>
</section>
<section class="section">
  <div class="home-heading"><div><h2>Featured Books</h2><p class="section-intro">Fresh picks from our collection.</p></div><a href="books.php">View all →</a></div>
  <div class="grid books home-books">
  <?php while($b=mysqli_fetch_assoc($featured)): ?>
    <div class="book card">
      <div class="cover">
        <?php if(!empty($b['image']) && file_exists(__DIR__.'/'.$b['image'])): ?><img src="<?=htmlspecialchars($b['image'])?>" alt="<?=htmlspecialchars($b['title'])?>"><?php else: ?><span><?=htmlspecialchars(strtoupper(substr($b['title'],0,1)))?></span><?php endif; ?>
      </div>
      <span class="small"><?=htmlspecialchars($b['category']??'General')?></span>
      <h3><?=htmlspecialchars($b['title'])?></h3><p>by <?=htmlspecialchars($b['author'])?></p>
      <strong>₹<?=number_format($b['price'],2)?></strong>
      <a class="btn smallbtn" href="book-details.php?id=<?=$b['id']?>">View Book</a>
    </div>
  <?php endwhile; ?>
  </div>
</section>
<section class="section">
  <h2>Why choose BookNest?</h2>
  <div class="grid three">
    <div class="card feature-card"><div class="feature-icon">📚</div><h3>Useful Collection</h3><p>Books for students, developers and everyday readers.</p></div>
    <div class="card feature-card"><div class="feature-icon">💳</div><h3>Student Friendly</h3><p>Simple shopping with clear prices and easy ordering.</p></div>
    <div class="card feature-card"><div class="feature-icon">🚚</div><h3>Easy Ordering</h3><p>Add your favourite books to cart and place an order in a few clicks.</p></div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
