-- Create the database
CREATE DATABASE IF NOT EXISTS test2;
USE test2;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    balance DECIMAL(15,2) DEFAULT 10000.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE
);

-- Stock sectors
CREATE TABLE IF NOT EXISTS sectors (
    sector_id INT AUTO_INCREMENT PRIMARY KEY,
    sector_name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT
);

-- Companies
CREATE TABLE IF NOT EXISTS companies (
    company_id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(100) NOT NULL,
    sector_id INT,
    description TEXT,
    FOREIGN KEY (sector_id) REFERENCES sectors(sector_id)
);

-- Stocks
CREATE TABLE IF NOT EXISTS stocks (
    stock_id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    symbol VARCHAR(10) NOT NULL UNIQUE,
    current_price DECIMAL(15,2) NOT NULL,
    day_high DECIMAL(15,2),
    day_low DECIMAL(15,2),
    volume BIGINT,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(company_id)
);

-- Historical prices
CREATE TABLE IF NOT EXISTS stock_prices (
    price_id INT AUTO_INCREMENT PRIMARY KEY,
    stock_id INT NOT NULL,
    price DECIMAL(15,2) NOT NULL,
    record_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (stock_id) REFERENCES stocks(stock_id)
);

-- User portfolios
CREATE TABLE IF NOT EXISTS portfolios (
    portfolio_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    stock_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    average_purchase_price DECIMAL(15,2) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (stock_id) REFERENCES stocks(stock_id),
    UNIQUE KEY (user_id, stock_id)
);

-- Transactions
CREATE TABLE IF NOT EXISTS transactions (
    transaction_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    stock_id INT NOT NULL,
    transaction_type ENUM('BUY', 'SELL') NOT NULL,
    quantity INT NOT NULL,
    price_per_share DECIMAL(15,2) NOT NULL,
    total_amount DECIMAL(15,2) NOT NULL,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (stock_id) REFERENCES stocks(stock_id)
);

-- Watchlists
CREATE TABLE IF NOT EXISTS watchlists (
    watchlist_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    stock_id INT NOT NULL,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (stock_id) REFERENCES stocks(stock_id),
    UNIQUE KEY (user_id, stock_id)
);

-- Market news
CREATE TABLE IF NOT EXISTS market_news (
    news_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    publish_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO sectors (sector_name, description) VALUES 
('Technology', 'Tech companies including software and hardware'),
('Finance', 'Banks and financial services'),
('Healthcare', 'Pharmaceuticals and medical services'),
('Energy', 'Oil, gas and renewable energy');

INSERT INTO companies (company_name, sector_id, description) VALUES
('Apple Inc.', 1, 'Maker of iPhone and Mac computers'),
('JPMorgan Chase', 2, 'Global financial services firm'),
('Pfizer', 3, 'Pharmaceutical company'),
('Exxon Mobil', 4, 'Oil and gas corporation');

INSERT INTO stocks (company_id, symbol, current_price, day_high, day_low, volume) VALUES
(1, 'AAPL', 175.32, 176.45, 174.89, 45000000),
(2, 'JPM', 145.67, 146.23, 145.12, 12000000),
(3, 'PFE', 42.15, 42.45, 41.98, 18000000),
(4, 'XOM', 80.23, 80.67, 80.05, 15000000);

INSERT INTO stock_prices (stock_id, price) VALUES
(1, 174.50), (1, 173.75), (1, 174.20),
(2, 144.80), (2, 145.10), (2, 145.45),
(3, 41.90), (3, 42.05), (3, 42.10),
(4, 79.85), (4, 80.10), (4, 80.15);

INSERT INTO market_news (title, content) VALUES
('Tech Stocks Rally', 'Technology stocks gained today led by Apple...'),
('Fed Rate Decision', 'Federal Reserve kept interest rates unchanged...'),
('Oil Prices Fall', 'Energy sector declines as oil prices drop...');