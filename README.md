# News Aggregator PHP Application

This is a clean, aesthetically pleasing, pure PHP web application for the News Aggregator Assignment (#7) by ATSAPFACK KAMGA DONALD.

## Features Completed
1. **Login Screen**: Secure user authentication.
2. **Categories Screen**: List of interactive categories.
3. **News Feed Screen**: The dashboard with modern card UI, displaying all latest news. Filtering supported.
4. **Details Screen**: Reading view for an article, handling full content display.
5. **Bookmarks Screen**: Saves your favorite articles.
6. **Profile / Requirements Screen**: Displays account details and assignment requirement checklist.

## Design
* Built without bulky external CSS frameworks like Bootstrap or Tailwind.
* Hand-crafted beautiful **Vanilla CSS** (`assets/style.css`) using CSS variables, a sleek dark-mode, system fonts (`Inter`), flex/grid layouts, and micro-interactions on hover.

## Database
Uses lightweight `SQLite`.
* Includes a seed script to generate tables and sample data.
* `users` table holds the login credentials:
  * Username: **student**
  * Password: **password**

## How to Run This Application

Because it's built using standard PHP, it needs a server to handle PHP processing.

### Option 1: Using XAMPP / WAMP (Recommended for Beginners)
1. Copy the entire `News Aggregator` folder into your `htdocs` (for XAMPP) or `www` (for WAMP) folder.
2. Open your browser and navigate to `http://localhost/News Aggregator`.
3. The integrated router in `index.php` will guide you correctly if configured out of the box.

### Option 2: Using Built-in PHP Development Server
If you have PHP installed in your system's PATH, you can run the application seamlessly locally:
1. Open a terminal or command prompt inside this folder.
2. If you haven't seeded the database, run: `php seed.php`
3. Start the PHP server: `php -S localhost:8000`
4. Open your browser and go to `http://localhost:8000/`. You will be immediately redirected to the beautifully styled login page!

## Notes for Examiner
* The application implements a single `index.php` entry point mapped manually using pure PHP logic (no complex htaccess rewrite needed if configured properly via internal web server route mapping or default root handling).
* Authentication checks are correctly abstracted.
