<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>📈 StockView — News</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body {
  margin: 0; font-family: 'Inter', sans-serif;
  background: #f1f5f9; color: #1e293b;
}
header {
  background: linear-gradient(90deg, #1f2937, #0f172a);
  color: #fff; padding: 1rem;
  text-align: center; font-size: 2rem; font-weight: 600;
  letter-spacing: .5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  position: relative;
}
.back-button {
  position: absolute;
  left: 1rem;
  top: 50%;
  transform: translateY(-50%);
  background: rgba(255,255,255,0.1);
  border: none;
  color: white;
  padding: 0.5rem 1rem;
  border-radius: 5px;
  cursor: pointer;
  font-size: 1rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  transition: background 0.2s;
}
.back-button:hover {
  background: rgba(255,255,255,0.2);
}
.container {
  max-width: 1200px; margin: 2rem auto; padding: 0 1rem;
}
.search-bar {
  text-align: center; margin-bottom: 2rem;
}
.search-bar input {
  width: 60%; max-width: 400px; padding: 0.7rem 1rem;
  border: 1px solid #cbd5e1; border-radius: 25px;
  outline: none; font-size: 1rem;
}
.search-bar button {
  padding: 0.7rem 1rem; margin-left: 0.5rem;
  border: none; border-radius: 25px;
  background: #3b82f6; color: #fff;
  font-size: 1rem; cursor: pointer;
  transition: 0.3s;
}
.search-bar button:hover {
  background: #2563eb;
}
.news-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 1.5rem;
}
.news-card {
  background: #fff; padding: 1.2rem; border-radius: 12px;
  box-shadow: 0 4px 6px rgba(0,0,0,0.05);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  position: relative; overflow: hidden;
  border-top: 4px solid #3b82f6;
}
.news-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 15px rgba(0,0,0,0.1);
}
.news-title {
  font-size: 1.2rem; font-weight: 600; margin-bottom: .4rem;
  color: #0f172a;
}
.news-meta {
  font-size: 0.85rem; color: #64748b; margin-bottom: .6rem;
}
.news-content {
  font-size: 0.95rem; line-height: 1.5; color: #334155;
}
footer {
  text-align: center; padding: 2rem;
  background: #1e293b; color: #fff; margin-top: 3rem;
}
footer a {
  color: #93c5fd; text-decoration: none;
}
</style>
</head>
<body>

<header>
  <button class="back-button" onclick="window.history.back()">← Back</button>
  📈 StockView — Latest Market News
</header>

<div class="container">

  <div class="search-bar">
    <form method="get">
      <input type="text" name="q" placeholder="Search news…" value="<?= htmlspecialchars($search) ?>">
      <button type="submit">Search</button>
    </form>
  </div>

  <?php if (empty($news)): ?>
    <p style="text-align:center; font-size:1.2rem;">😔 No news articles found for your search.</p>
  <?php else: ?>
  <div class="news-grid">
    <?php foreach ($news as $n): ?>
      <div class="news-card">
        <div class="news-title"><?= htmlspecialchars($n['title']) ?></div>
        <div class="news-meta">
          🆔 <?= $n['news_id'] ?> | 📅 <?= $n['publish_date'] ?>
        </div>
        <div class="news-content">
          <?= htmlspecialchars($n['content']) ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

</div>

<footer>
  &copy; <?= date('Y') ?> <a href="#">StockView</a> — All rights reserved.
</footer>

</body>
</html>