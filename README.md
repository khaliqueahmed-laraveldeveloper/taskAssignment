# Task Manager Application

### introduction:
I develop this application with **Laravel 13.8.0** and **v8.5.4**. This is just an interview based coding assignment.This application provides an interface for creating, editing, deleting, and organizing tasks with project based categorization and drag and drop priority reordering.I use CDN of sortable js and Bootstrap 5 for quick use.I use update version and meta variable so those will be use as fillable moreover i try to keep the thing simple and use all possible concept in this project i can use.
## Importent Note:
You must need to seed the db for some project value for testing on the base of project task will be created and system work.
Here i am using CDNs so make sure these working perfectly spcily js.

# Installation & Setup
## Requirements
- PHP 8.3 or higher
- Composer installed
- MySQL 5.7 or higher
- Node.js 18 or above
- Setup Steps
## Todo Steps
First, go into the project folder

Then install PHP dependencies:
composer install

Create environment file and generate app key:
cp .env.example .env
php artisan key:generate

Now configure database inside .env file:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=taskmanager
DB_USERNAME=root
DB_PASSWORD=your_password

Create database in MySQL:
mysql -u root -p
CREATE DATABASE taskmanager;
exit

Run migrations:
php artisan migrate

Run seeders for defult Projects information (Importent)
php artisan db:seed

Install frontend dependencies:
npm install

Build assets:
For development:

npm run build

Run the project:
php artisan serve

Open in browser:
http://localhost:8000

###For production:
Deployment Guide
Upload project to server

cd /var/www
copy the project in your server folder and move in that one folder

Install dependencies

composer install --no-dev --optimize-autoloader
npm install
npm run build

Setup environment

cp .env.example .env
php artisan key:generate

Then update database credentials inside .env file.

Run migrations

php artisan migrate --force
php artisan db:seed --force

Set permissions

chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data /var/www/taskmanager

Web server setup

For Nginx, set root to:
.../taskmanager/public

For Apache, set document root to:
.../taskmanager/public

Make sure rewrite rules are enabled.


## Features:

### Core Features 
- **Create Tasks**: Add new tasks with name, priority, and project assignment
- **Edit Tasks**: Modify task details through a modal interface
- **Delete Tasks**: Remove tasks with confirmation dialog for safety
- **Drag & Drop Reordering**: Intuitively reorder tasks to set priorities (drag to move tasks up/down)
- **Auto Priority Update**: Priority numbers automatically update based on task position
- **Timestamps**: All tasks include created at and updated at timestamps
- **MySQL Database**: Using mysql db storage with proper relational structure

- **Project Management**: Assign tasks to different projects
- **Project Filtering**: View tasks filtered by project using a dropdown selector
- **Relational Database**: Proper foreign key constraints with cascade delete
- **Responsive Design**: Bootstrap 5 styling with mobile-friendly interface



### Technology Stack
- **Framework**: Laravel 13.7+ (latest version)
- **PHP**: 8.5+ (with strict typing support and also for meta variable use)
- **Database**: MySQL 5.7+
- **Frontend**: Bootstrap 5.3.3, Sortable.js (drag & drop)
- **Build Tool**: Vite
- **Testing**: Pest PHP
