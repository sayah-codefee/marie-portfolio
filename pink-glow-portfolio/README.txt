PINK GLOW PORTFOLIO — PHP + MYSQL GUESTBOOK (XAMPP)

WHAT WAS ADDED
- Public Guestbook section matching the portfolio's pink and dark design.
- Visitors can enter a display name and message.
- PHP stores messages in MySQL/MariaDB.
- Newly posted messages appear in the public feed.
- Uses PDO prepared statements, HTML output escaping, a CSRF token, and a simple hidden bot-trap field.

HOW TO INSTALL IN XAMPP
1. Extract the folder into: C:\xampp\htdocs\
   The final path should be C:\xampp\htdocs\pink-glow-portfolio\
2. Open XAMPP Control Panel.
3. Start Apache and MySQL.
4. Open http://localhost/phpmyadmin
5. Select Import, choose the database.sql file from this project, and click Import/Go.
   This creates the portfolio_db database and messages table.
6. Check config/database.php. XAMPP commonly uses username root and an empty password by default.
   If your MySQL credentials differ, update those settings.
7. Visit http://localhost/pink-glow-portfolio/

HOW TO TEST
1. Scroll to the Guestbook section.
2. Enter a name and a short message.
3. Click Post message.
4. The page returns to the Guestbook and displays the new public message.

IMPORTANT
- Open the website through http://localhost/...; do not double-click index.php.
- Messages are public and are automatically displayed after submission. Do not ask visitors to enter private information.
- This starter version does not include an admin moderation screen. Add moderation before publishing the site on the public internet.
- For production hosting, change default database credentials, use HTTPS, and add stronger anti-spam/rate limiting.
- The old contact form is still present and currently uses its email-app placeholder. The new public Guestbook is a separate feature.

FILES
- index.php                 Main portfolio and public message display
- style.css                 Portfolio and guestbook styles
- script.js                 Existing interactive effects
- config/database.php       PDO database connection
- send-message.php          Validates and stores guestbook submissions
- database.sql              Database and table setup
- assets/                   Existing portfolio assets
