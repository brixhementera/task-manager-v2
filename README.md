# Task Manager

A web-based task management application built with Laravel 12, designed to help small teams organize projects, assign tasks, track progress, and manage deadlines.

## Features

### Authentication
- User registration and login.
- Email verification.
- Password reset and profile management.

### Project Management
- Create, view, update, and delete projects.
- Projects are owned by their creators.
- Project owners can manage their projects and associated tasks.
- Project progress indicators based on completed tasks.

### Task Management
- Create, view, update, and delete tasks.
- Assign tasks to registered users.
- Set task status: To Do, In Progress, and Done.
- Set task priority: Low, Medium, and High.
- Set due dates.
- Organize tasks using tags.
- View tasks assigned to the authenticated user.
- Highlight overdue tasks.

### Authorization
- Project owners can manage their projects and tasks.
- Project owners and assigned users can view project tasks.
- Assigned users can update task status only.
- Assigned users cannot modify other task details or delete tasks.
- Users cannot access projects or tasks they are not authorized to view.

## Technology Stack

- **Backend:** PHP 8.2+, Laravel 12
- **Frontend:** Blade, Tailwind CSS
- **Build Tool:** Vite
- **Database:** MySQL
- **Authentication:** Laravel Breeze
- **Testing:** PHPUnit

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL

## Installation

1. Clone the repository:

   ```bash
   git clone <repository-url>
   cd task-manager-v2
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Install frontend dependencies:

   ```bash
   npm install
   ```

4. Create your environment file:

   ```bash
   cp .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Configure your database credentials in `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=task_manager
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. Run database migrations and seed the database:

   ```bash
   php artisan migrate --seed
   ```

8. Build frontend assets:

   ```bash
   npm run build
   ```

9. Start the development server:

   ```bash
   php artisan serve
   ```

10. Open `http://127.0.0.1:8000` in your browser.

## Demo Account

The database seeder creates sample users, projects, tasks, and tags.

Use the following account to explore the application:

- **Email:** test@example.com
- **Password:** password

Run `php artisan migrate --seed` to generate the sample data.

**Note:** Demo credentials are intended for local development and evaluation only. Do not use these credentials in production.

## Running Tests

Run the automated test suite:

```bash
php artisan test
```

The project includes tests covering authentication, registration, profile management, project authorization, task assignment, and task permissions.

## Design

The interface follows a modern SaaS dashboard approach, with a light theme, reusable Blade components, consistent design tokens, responsive layouts, and clear task status indicators.

## License

This project was developed as a practical Laravel application for demonstration and job application purposes.