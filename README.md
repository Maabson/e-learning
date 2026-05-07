# e-learning app

## Features
- [x] Authentication with token.
- [x] Faker generator to insert Teacher and Student data.
- [x] Share files max 50 Mb.
- [x] Read file.
- [x] Attendance.
- [x] CRUD material, class, student, teacher, classroom, subject => for admin role
- [x] Discussion
- [ ] Chat admin *next*

## Configuration

Create a database in phpMyAdmin with the name e-learning, then import the e-learning.sql database

Configuration in the conn.php file inside the config/ folder:

```php
$server = "localhost";
$username = "root";
$password = "";
$database = "e-learning";
```

>Adjust according to your web server configuration.

## Running

Run CMD / Git Bash, then navigate to the e-learning/ folder, and type the command php -S localhost:3000, then open your Browser and enter the address localhost:3000.

* to login as admin with admin level use:
Username = admin
Password = admin
* to login as admin with user level use:
Username = user
Password = user
* to login as teacher:
NIP = 013933
Password = 61
* to login as Student:
NIS = 0273
Password = 79

## Tools
- bootstrap 4.6.0 https://getbootstrap.com/docs/4.6/getting-started/download/
- Faker generator by https://github.com/fzaninotto/Faker
- Sweetalert by https://github.com/t4t5/sweetalert

## Minutes
Jika ingin bertanya lebih lanjut bisa WhatsApp ke __+62 888-668-887-32__ atau email ke __febiarifin0@gmail.com__ .

~terima kasih