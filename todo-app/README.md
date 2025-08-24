# To-Do List Application

A simple To-Do List application built with CodeIgniter 4 (PHP) for the backend and vanilla JavaScript for the frontend. The application is containerized using Docker for easy setup and deployment.

## Features

- Create, read, update, and delete tasks
- Mark tasks as complete/incomplete
- Responsive design that works on desktop and mobile
- RESTful API backend
- Containerized with Docker

## Prerequisites

- Docker and Docker Compose installed on your system

## Getting Started

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd todo-app
   ```

2. **Start the application**
   ```bash
   docker-compose up -d
   ```
   This will start three services:
   - `todo-app`: The CodeIgniter application
   - `todo-db`: MySQL database
   - `todo-pma`: phpMyAdmin for database management (optional)

3. **Access the application**
   - Frontend: http://localhost:8080
   - phpMyAdmin: http://localhost:8081 (username: `todo_user`, password: `secret`)

4. **Initialize the database**
   - The database will be created automatically when the containers start.
   - The required `tasks` table will be created automatically by the application.

## API Endpoints

- `GET /tasks` - Get all tasks
- `GET /tasks/{id}` - Get a specific task
- `POST /tasks` - Create a new task
- `PUT /tasks/{id}` - Update a task
- `DELETE /tasks/{id}` - Delete a task

## Running Tests

To run the PHPUnit tests:

```bash
docker-compose exec app ./vendor/bin/phpunit
```

## Project Structure

```
todo-app/
├── backend/               # Backend (CodeIgniter)
│   ├── application/       # Application code
│   │   ├── config/        # Configuration files
│   │   ├── controllers/   # Controllers
│   │   ├── models/        # Models
│   │   └── views/         # Views
│   └── public/            # Publicly accessible files
├── frontend/              # Frontend code
│   ├── css/               # Stylesheets
│   └── js/                # JavaScript files
├── docker/                # Docker configuration
│   ├── mysql/             # MySQL configuration
│   └── php/               # PHP configuration
└── docker-compose.yml     # Docker Compose configuration
```

## Environment Variables

You can customize the application by creating a `.env` file in the project root with the following variables:

```
DB_HOST=db
DB_USERNAME=todo_user
DB_PASSWORD=secret
DB_DATABASE=todo_db
```

## Stopping the Application

To stop the application, run:

```bash
docker-compose down
```

## License

This project is open-source and available under the MIT License.
