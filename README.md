EConnect
Github: https://github.com/josephbrundage1/EConnect
EConnect is a ticket reservation website inspired by Ticketmaster and Live Nation. It is designed for smaller venues and allows people to browse events, create accounts, reserve tickets, and leave reviews. It also gives adminis the ability manage events and respond to inquiries.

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

Installing with XAMPP

Follow these steps to get EConnect running on your computer:

Install and open XAMPP.

Start Apache and MySQL.

Extract the EConnectV0.3 folder into C:\xampp\htdocs\.

Open phpMyAdmin by going to http://localhost/phpmyadmin.

Create a new database named econnect.

Select the database and click Import.

Import the file EConnectV0.3/database/econnect.sql.

Open EConnect in your browser at http://localhost/EConnect.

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

Password: Econnect1

Authenitcated non admin account

Username: Guest

Email: guest@econnect.com

Password: Guest1234

Main Application Pages

Page

Purpose

index.php

Browse available events

event.php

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