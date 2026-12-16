EConnect

EConnect is an event reservation website inspired by Ticketmaster and Live Nation. It is designed for smaller venues and allows people to browse events, create accounts, reserve tickets, and leave reviews. It also gives administrators a way to manage events and respond to inquiries.

Features

Visitors

Browse upcoming events.

View event details, including the date, venue, genre, price, and available tickets.

Create an account or log in.

Send contact or booking inquiries.

Registered users

Log in and log out.

Reserve tickets for events.

View their ticket reservations.

Leave reviews for events they attended.

Upload an optional image with a review.

Send contact or booking inquiries.

Administrators

Access the admin portal.

Add, edit, and delete events.

View inquiries and update their status.

Requirements

To run EConnect, you will need:

PHP 8.2 or later.

MySQL or MariaDB.

Apache or another web server that supports PHP.

A web browser.

The included database export was created using PHP 8.2.12 and MariaDB 10.4.32.

Installing with XAMPP

Follow these steps to get EConnect running on your computer:

Install and open XAMPP.

Start Apache and MySQL.

Extract the EConnectV0.3 folder into C:\xampp\htdocs\.

Open phpMyAdmin by going to http://localhost/phpmyadmin.

Create a new database named econnect.

Select the database and click Import.

Import the file EConnectV0.3/database/econnect.sql.

Open EConnectV0.3/includes/functions.php and check the database settings:

const DB_HOST = '127.0.0.1';
const DB_NAME = 'econnect';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';

If your MySQL username or password is different, update those settings.

Open EConnect in your browser at http://localhost/EConnectV0.3/.

Database

EConnect uses five database tables:

users – Stores user accounts, password hashes, and account roles.

events – Stores event details and ticket availability.

reservations – Keeps track of tickets reserved by users.

reviews – Stores event ratings, written reviews, and optional image paths.

inquiries – Stores contact and booking inquiries and their current status.

The database relationships are shown in ERD.png.

Administrator Account

The included database has an administrator account with these details:

Username: admin

Email: admin@econnect.com

The database only contains a password hash, so the original password is not available.

If you do not know the administrator password, you can create a regular account through the website and then give that account administrator access through phpMyAdmin.

Run this SQL command:

UPDATE users
SET user_role = 'admin'
WHERE user_email = 'your-email@example.com';

Replace your-email@example.com with the email address you used to register.

After updating the account, log out and log back in for the new permissions to take effect.

Main Application Pages

Page

Purpose

index.php

Browse available events

event.php?id=...

View event details and reviews

register.php

Create an account

login.php / logout.php

Log in or out

reserve.php

Reserve event tickets

my-reservations.php

View your reservations

inquiries/create.php

Submit an inquiry

admin/index.php

Manage events as an administrator

inquiries/admin.php

Manage submitted inquiries

reviews/create.php

Submit an event review

Project Limitations

EConnect focuses on basic ticket reservations for smaller venues. It does not currently support real payment processing, electronic ticket generation, seat selection, or changing ticket prices based on demand.

When someone makes a reservation, the system records the number of tickets reserved and updates the number of available tickets for that event.

Team

Joey Brundage

Oscar Bankemper