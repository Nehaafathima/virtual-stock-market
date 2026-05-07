<?php
// List of creative market titles
$sample_titles = [
    "Opening Bell Insights",
    "Wall Street Wrap",
    "Closing Numbers",
    "Investor’s Brief",
    "Market Movers Today",
    "Stocks in Focus",
    "Economic Snapshot",
    "Global Market Pulse",
    "Financial Highlights",
    "Sector Spotlight",
    "Earnings Roundup",
    "Pre-Market Preview",
    "Trader’s Journal",
    "Analyst Commentary",
    "Daily Recap",
    "Market Signals",
    "Top Gainers & Losers",
    "International Markets Watch",
    "Midday Market Check",
    "Commodities Corner"
];

// Sample contents
$sample_contents = [
    "Markets closed higher today as tech stocks led the rally, supported by positive economic data.",
    "Oil prices surged amid geopolitical tensions, lifting energy stocks across the board.",
    "The Federal Reserve hinted at a pause in rate hikes, boosting investor confidence.",
    "Retail sales exceeded expectations, driving consumer discretionary stocks higher.",
    "Gold prices fell as the dollar strengthened, weighing on mining shares.",
    "Banking stocks gained after strong quarterly earnings reports beat analysts' estimates.",
    "Healthcare sector underperformed due to regulatory concerns and weak forecasts.",
    "Semiconductors rallied sharply following upbeat forecasts from major chipmakers.",
    "Small-cap stocks outpaced large caps as investors sought growth opportunities.",
    "Automakers posted solid gains after announcing record EV sales this quarter."
];

// Generate 200 news items
$news = [];
for ($i = 1; $i <= 200; $i++) {
    $date = sprintf('2025-%02d-%02d', rand(1, 12), rand(1, 28));
    $title = $sample_titles[array_rand($sample_titles)] . " — Report #{$i}";
    $news[] = [
        'news_id' => $i,
        'publish_date' => $date,
        'title' => $title,
        'content' => $sample_contents[array_rand($sample_contents)]
    ];
}

// Optional: search
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
if ($search !== '') {
    $news = array_filter($news, function ($n) use ($search) {
        return stripos($n['title'], $search) !== false || stripos($n['content'], $search) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>📈 StockView — News</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
/*
 * StockView Enhanced CSS
 * New Colors:
 * - Primary Accent (Red): #e34e56
 * - Secondary Accent (Blue): #5e95e8
 * - Background Dark: #101625
 * - Card/Container Dark: #1c2438
 * - Text Light: #e2e8f0
 */

/* ==================================== */
/* 1. Global & Body Styles */
/* ==================================== */

body {
    margin: 0; 
    font-family: 'Inter', sans-serif;
    /* Updated background with a darker overlay and 'fixed' scrolling */
    background: linear-gradient(rgba(16, 22, 37, 0.9), rgba(16, 22, 37, 0.9)), 
    url("https://wallpapers.com/images/hd/trading-1920-x-1080-wallpaper-wcr6eihia0xqas5e.jpg") center/cover fixed; 
    color: #e2e8f0; /* Light text for dark background */
    min-height: 100vh;
    position: relative;
}

/* ==================================== */
/* 2. Back Button (Fixed Top Left) */
/* ==================================== */

.back-button {
    position: fixed; /* Anchored to the viewport/background */
    top: 20px;
    left: 20px;
    background: #5e95e8; /* Secondary Accent Blue */
    color: #ffffff;
    border: none;
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-weight: 600;
    cursor: pointer;
    font-size: 1rem;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4);
    transition: background-color 0.3s ease, transform 0.2s;
    z-index: 1000;
}

.back-button:hover {
    background: #4a82d0; /* Darker blue on hover */
    transform: translateY(-2px);
}

/* ==================================== */
/* 3. Header & Navigation */
/* ==================================== */

header {
    background: #1c2438; 
    color: #5e95e8; /* Secondary Accent Blue */
    padding: 1rem 0;
    text-align: center;
    font-size: 2.2rem;
    font-weight: 700;
    letter-spacing: 1px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.6);
    margin-bottom: 30px;
    border-bottom: 2px solid #e34e56; /* Accent line */
}

.container {
    max-width: 1300px; 
    margin: 2rem auto;
    padding: 0 1.5rem;
}

.search-bar {
    text-align: center;
    margin-bottom: 3rem;
}

.search-bar input {
    width: 60%;
    max-width: 450px; 
    padding: 0.8rem 1.2rem;
    border: 2px solid #334155;
    border-radius: 30px;
    outline: none;
    font-size: 1.05rem;
    background: #101625; /* Match body dark background for input field */
    color: #e2e8f0;
    transition: border-color 0.3s;
}

.search-bar input:focus {
    border-color: #5e95e8; 
    box-shadow: 0 0 10px rgba(94, 149, 232, 0.5);
}

.search-bar button {
    padding: 0.8rem 1.5rem;
    margin-left: 0.8rem;
    border: none;
    border-radius: 30px;
    background: #e34e56; /* Primary Accent Red */
    color: #fff;
    font-size: 1.05rem;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.search-bar button:hover {
    background: #c73c44; 
}

/* ==================================== */
/* 4. News Grid & Card */
/* ==================================== */

.news-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2rem; /* Increased gap */
}

.news-card {
    background: #1c2438; /* Card/Container Dark */
    padding: 1.5rem; 
    border-radius: 16px; 
    box-shadow: 0 6px 15px rgba(0,0,0,0.5); 
    border-left: 5px solid #e34e56; /* Left border accent */
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-left-color 0.3s;
    position: relative;
    color: #e0e7ff;
}

.news-card:hover {
    transform: translateY(-7px); /* More pronounced lift */
    box-shadow: 0 15px 25px rgba(0,0,0,0.9);
    border-left-color: #5e95e8; /* Change accent color on hover */
}

.news-title {
    font-size: 1.35rem; 
    font-weight: 700;
    margin-bottom: 0.5rem;
    color: #5e95e8; /* Secondary Accent Blue */
    line-height: 1.3;
}

.news-meta {
    font-size: 0.9rem;
    color: #93a3b9; 
    margin-bottom: 1rem;
    font-style: italic;
    border-bottom: 1px dashed #334155;
    padding-bottom: 0.5rem;
}

.news-content {
    font-size: 1rem;
    line-height: 1.6;
    color: #c7d2e0; 
}

/* ==================================== */
/* 5. Footer */
/* ==================================== */

footer {
    text-align: center;
    padding: 2rem 1rem;
    background: #1c2438;
    color: #93a3b9;
    margin-top: 4rem;
    font-size: 0.9rem;
    border-top: 1px solid #334155;
}

footer a {
    color: #e34e56; /* Primary Accent Red for links */
    text-decoration: none;
    font-weight: 600;
}

footer a:hover {
    text-decoration: underline;
}

/* ==================================== */
/* 6. Media Queries (Responsiveness) */
/* ==================================== */

@media (max-width: 768px) {
    header {
        font-size: 1.5rem;
        padding: 0.8rem 0;
    }

    .container {
        padding: 0 1rem;
    }

    .search-bar input {
        width: 90%;
        margin-bottom: 1rem;
        border-radius: 8px;
    }

    .search-bar button {
        margin-left: 0;
        width: 90%;
        border-radius: 8px;
    }

    .news-grid {
        gap: 1.5rem;
    }
    
    .news-card {
        padding: 1rem;
    }

    .back-button {
        top: 10px;
        left: 10px;
        padding: 0.4rem 0.8rem;
        font-size: 0.9rem;
    }
}
</style>
</head>
<body>

<!-- Back button added here, fixed to the top left of the background -->
<button onclick="history.back()" class="back-button" aria-label="Go back">← Back</button>

<header>📈 StockView — Latest Market News</header>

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
                    🆔 <?= $n['news_id'] ?> | 📅 <?= date('d M Y', strtotime($n['publish_date'])) ?>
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