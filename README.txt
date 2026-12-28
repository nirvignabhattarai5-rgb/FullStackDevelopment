LEARNING HUB - WORKSHOP PARTS 1 AND 2

This project uses your Learning Hub layout and original course examples:
HTML Basics, CSS Styling, JavaScript Essentials and Python Programming.

FEATURES COMPLETED
PART 1 - CONNECT AND CRUD
- PDO database connection using config.php and connect.php.
- Database-driven course list; no hard-coded course array is used for the main list.
- Add, edit and delete course pages.
- Prepared SQL statements for database operations.
- Server-side validation and escaped output.
- Delete requires a POST confirmation form.

PART 2 - SECURE UPLOAD AND SEARCH
- Optional JPG, PNG or WEBP image upload, maximum 2 MB.
- MIME type is checked using PHP finfo; the browser's file extension is not trusted.
- Images receive random filenames and are stored in uploads/.
- Edit keeps the old image when no new image is selected.
- Replacing an image removes the old file after the database update.
- Deleting a course also removes its stored image.
- Search checks course title and description.
- Filter uses the fixed course-level choices: Beginner, Intermediate and Advanced.
- Pagination uses 10 courses per page.
- Search and filter values are retained when moving between pages.
- The uploads folder contains an .htaccess rule to block execution of script files.

FILES
- index.php: course list, search, filter and pagination.
- add.php: add a course and optional image.
- edit.php: edit a course and optionally replace its image.
- delete.php: confirmation and deletion.
- config.example.php: database configuration template.
- connect.php: PDO connection.
- functions.php: escaping, validation, duration helpers and secure upload helpers.
- database.sql: creates the courses table and inserts four sample courses.
- style.css: Learning Hub design and Part 2 controls.
- uploads/: uploaded course images.
- .gitignore: excludes config.php and uploaded files except .gitkeep.

SETUP
1. Extract the ZIP into your workshop folder.
2. Copy config.example.php and rename the copy to config.php.
3. Enter your own database name, username and password in config.php.
4. Import database.sql in phpMyAdmin.
   IMPORTANT: If you already imported Part 1's database.sql, do not import it again,
   because it will add the four sample courses again. Your Part 1 table already has
   the image column. If you have a different existing table, add a nullable image
   column appropriate to your schema.
5. Make sure the uploads folder is writable by PHP.
6. Start locally with: php -S localhost:8000
7. Open http://localhost:8000/index.php

LOCAL SSH TUNNEL (if using the Herald College database)
Terminal 1:
ssh -p 50222 -N -L 3307:127.0.0.1:3306 YOUR_USERNAME@fullstack.heraldcollege.edu.np

Keep Terminal 1 open. The local config selects 127.0.0.1 port 3307 when PHP is
started with php -S.

UPLOAD TO THE WORKSHOP SERVER
From inside the workshop folder:
scp -P 50222 -r . YOUR_USERNAME@fullstack.heraldcollege.edu.np:~/workshops/workshop/

Replace YOUR_USERNAME with your own login. Use the exact deployment path and URL
specified by your tutor/workshop sheet.

TEST CHECKLIST
1. Open the home page and confirm that database courses appear.
2. Add a course with no image.
3. Add a course with a JPG, PNG or WEBP image under 2 MB.
4. Try a file larger than 2 MB and a non-image file; both should be rejected.
5. Edit a course without selecting a new image; the current image should remain.
6. Edit a course and select a new image; the new image should display and old image
   should be removed from uploads/.
7. Delete a course and check that its image is removed from uploads/.
8. Search using a word in a title and a word in a description.
9. Filter by Beginner, Intermediate or Advanced.
10. Combine search and filter, then move between pages and check the values remain.
11. Try a search with no results and confirm the "No records found" message appears.

IMPORTANT
- Database credentials are not included. Add your own in config.php.
- This project has not been connected to or tested against your college database;
  you must test it with your own database credentials and server permissions.
- Add sound.mp3 and video.mp4 to the project folder if you want the audio/video
  players to play media.
- PHP must have PDO MySQL, fileinfo and file upload support enabled.
