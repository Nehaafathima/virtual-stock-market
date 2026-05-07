<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'stock_market_game');
$error = '';
$support_email = "sonasaju6363@gmail.com";
// Determine the URL to go back to, or a default if none is available
$back_url = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '/'; // You might want to change the default '/'
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support - Stock Market Game</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: #121826;
            color: #cbd5e1;
            font-family: 'Inter', Arial, sans-serif;
            margin: 0;
            min-height: 100vh;
            /* Center the main content */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            text-align: center;
            /* Required for absolute positioning of the back button */
            position: relative; 
        }
        
        .content-wrapper {
            max-width: 600px;
            width: 100%;
            padding: 20px;
        }

        h1 {
            color: #60a5fa;
            font-weight: 700;
            margin-bottom: 12px;
            font-size: 2.5rem;
        }
        p {
            font-size: 1.1rem;
            line-height: 1.6;
        }
        .support-email {
            font-size: 1.25rem;
            margin: 30px 0;
            padding: 10px;
            border-radius: 8px;
            display: inline-block;
        }
        .support-email a {
            color: #ef4444;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.19s;
        }
        .support-email a:hover {
            color: #dc2626;
        }

        /* Styling for the Back Button and Positioning */
        .back-button {
            /* Positioning the button in the top left */
            position: absolute; 
            top: 25px; /* Distance from the top */
            left: 25px; /* Distance from the left */

            /* Style */
            display: inline-block;
            padding: 10px 15px;
            background-color: #4f46e5;
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            transition: background-color 0.2s, transform 0.1s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            z-index: 10; /* Ensure it's on top of other elements */
        }
        .back-button:hover {
            background-color: #4338ca;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <a href="<?php echo $back_url; ?>" class="back-button">← Go Back</a>

    <div class="content-wrapper">
        <h1>StockView Support 📧</h1>
        <p>Need help with our stockview? For any issues, questions, or feedback, please reach out to our support team.</p>
        
        <div class="support-email">
            Contact us at: <a href="mailto:<?php echo $support_email; ?>"><?php echo $support_email; ?></a>
        </div>
        
        <p>We'll respond to your inquiry as soon as possible, typically within 24-48 hours.</p>
        
    </div>
</body>
</html>