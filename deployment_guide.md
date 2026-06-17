# Deployment Guide to Hostinger (Shared Hosting)

Follow these steps to deploy **Cinema Express** to Hostinger Shared Hosting (hPanel/cPanel).

## 1. Prepare Files
1. Export your local MySQL database (`ticketing_bioskop.sql`).
2. Zip the entire `ticketing_bioskop` project folder (excluding `/vendor` and `/node_modules` if you want to upload faster, but since it's shared hosting without SSH, it's easier to zip everything **including** `/vendor`).
   - *Note: Do NOT zip the parent folder, zip the contents so `app`, `public`, `system`, etc., are at the root of the zip.*

## 2. Upload to Hostinger
1. Login to Hostinger hPanel.
2. Go to **File Manager** -> navigate to your `public_html` (or your subdomain folder).
3. Upload the `.zip` file and **Extract** it there.
4. Ensure the `.htaccess` file in the root folder is present (this redirects all traffic to the `public/` folder securely).

## 3. Database Setup
1. In hPanel, go to **Databases** -> **MySQL Databases**.
2. Create a new database, user, and password. *Save these credentials*.
3. Open **phpMyAdmin** and import your `ticketing_bioskop.sql` file.

## 4. Environment Configuration
1. In the File Manager, rename the `.env.production` file you uploaded to `.env`.
   - *(If `.env` already exists, edit it directly).*
2. Edit the `.env` file with the Hostinger database credentials:
   ```env
   CI_ENVIRONMENT = production
   app.baseURL = 'https://yourdomain.com/'
   
   database.default.hostname = localhost
   database.default.database = u123456789_cinema
   database.default.username = u123456789_user
   database.default.password = YourStrongPassword!
   ```

## 5. Security Checklist
- Make sure `CI_ENVIRONMENT` is set to `production` so debug errors don't leak.
- Ensure the `writable/` folder has `755` or `777` permissions so CI4 can write logs, cache, and session files.
- Ensure `public/uploads/` has write permissions for poster uploads.

## 6. Access the App
Open `https://yourdomain.com/` in your browser. The app should be live!
