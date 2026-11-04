XAMPP Portfolio Contact Form - Setup

1. Start Apache and MySQL in XAMPP Control Panel.
2. Copy your portfolio HTML file into C:\xampp\htdocs\portfolio\ and name it index.html.
3. Copy action.php from this package into the same portfolio folder.
4. Open http://localhost/phpmyadmin/
5. Open the SQL tab and run the contents of database.sql.
6. In action.php, the default XAMPP settings are:
   host = localhost
   database = portfolio_db
   username = root
   password = (empty)
   Change them if your MySQL credentials differ.
7. Confirm your form has:
   <form id="contact-form" action="action.php" method="post">
   and these input names: name, phone, email, address, query.
8. The current confirmation-modal JavaScript can stay. It prevents the first submit,
   then contactForm.submit() sends the data to action.php after confirmation.
9. Open http://localhost/portfolio/ in your browser and submit a test message.
10. In phpMyAdmin, select portfolio_db > contact_messages > Browse to see saved rows.

Important:
- Do not open the site as a file (file:///...). Use http://localhost/portfolio/.
- This package saves messages to MySQL. It does not send email.
- For a public/hosted site, use a dedicated database user and a strong password rather
  than the default local XAMPP root account.
