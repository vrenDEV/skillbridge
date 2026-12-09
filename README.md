## Run SkillBridge locally with XAMPP

1. Start **Apache** and **MySQL** in XAMPP. Copy the `skillbridge` project folder into XAMPP’s `htdocs` folder. Check that `htdocs/skillbridge/index.php` exists.

2. Open `http://localhost/phpmyadmin` on a fresh installation. Select **Import**, choose `skillbridge-public.sql`, and click **Go**. The script creates the `skillbridge` database and loads the sample data.

3. In phpMyAdmin, open the **SQL** tab. Replace `CHOOSE_YOUR_PASSWORD` with your own password and run these statements to create the database account that the website uses.

   ```sql
   CREATE USER 'skillbridge_app'@'localhost'
   IDENTIFIED BY 'CHOOSE_YOUR_PASSWORD';

   GRANT SELECT, INSERT, UPDATE, DELETE, EXECUTE
   ON skillbridge.*
   TO 'skillbridge_app'@'localhost';
   ```

4. On macOS, create a file at `/Applications/XAMPP/xamppfiles/etc/skillbridge-db.php`. Add the following PHP and use the **same password** you chose in step 3.

   ```php
   <?php
   return 'CHOOSE_YOUR_PASSWORD';
   ```

   Keep this file outside `htdocs` and your GitHub repository. On Windows or Linux, choose a private location outside `htdocs` and update the `require` path in the project’s `db.php` to match.

5. Open `http://localhost/skillbridge/` and select **Sign up** to create a website account. The sample users have disabled passwords. The `skillbridge_app` account is used by PHP to connect to the database.
