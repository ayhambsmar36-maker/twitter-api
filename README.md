# Twitter RESTful API

This is my first RESTful API project, built with Laravel. The project is a Twitter-style backend that provides API endpoints for managing users, posts, and social interactions.

I created this project to learn how to design and build a RESTful API, work with Laravel controllers and models, validate requests, and connect an application to a database.

## Project Description

The Twitter API provides the backend foundation for a simple social media application. Clients such as a web application, mobile application, or API testing tool can communicate with the server using HTTP requests and receive JSON responses.

The API follows REST principles and uses standard HTTP methods:

- `GET` - Retrieve data
- `POST` - Create new data
- `PUT` or `PATCH` - Update existing data
- `DELETE` - Remove data

## Planned Features

- User registration and authentication
- User profiles
- Create, read, update, and delete posts
- View a list of posts
- Like and unlike posts
- Follow and unfollow users
- Request validation
- JSON API responses
- Database relationships using Laravel Eloquent

## Technologies Used

- **Laravel** - PHP web application framework
- **PHP** - Backend programming language
- **MySQL** - Relational database
- **Laravel Eloquent ORM** - Database interaction and relationships
- **RESTful API** - Communication through HTTP requests and JSON responses
- **Laravel Sanctum** - Optional API authentication

## Requirements

Before running the project, make sure you have installed:

- PHP 8.1 or newer
- Composer
- MySQL 8.0 or newer
- Postman or another API testing tool
- Node.js and npm, if frontend assets are used

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/ayhambsmar36-maker/twitter-api.git
   cd twitter-api
   ```

2. Install the PHP dependencies:

   ```bash
   composer install
   ```

3. Create the environment file:

   ```bash
   cp .env.example .env
   ```

4. Generate the Laravel application key:

   ```bash
   php artisan key:generate
   ```

5. Create a MySQL database named `twitter_api`.

6. Configure the MySQL connection in the `.env` file:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=twitter_api
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Update the username and password to match your local MySQL configuration.

7. Run the database migrations:

   ```bash
   php artisan migrate
   ```

8. If the project contains seeders, add sample data with:

   ```bash
   php artisan db:seed
   ```

9. Start the Laravel development server:

   ```bash
   php artisan serve
   ```

The API will be available at:

```text
http://127.0.0.1:8000/api
```

## MySQL Database

This project uses MySQL to store users, posts, likes, followers, and other application data.

Before running the migrations, make sure that:

- MySQL is running.
- The `twitter_api` database has been created.
- The database values in `.env` are correct.
- The MySQL user has permission to access the database.

Database table definitions are managed through Laravel migrations in the `database/migrations` directory.

## API Routes

API routes are defined in `routes/api.php`. Example RESTful endpoints may include:

| Method | Endpoint | Description |
| --- | --- | --- |
| `POST` | `/api/register` | Register a new user |
| `POST` | `/api/login` | Log in a user |
| `GET` | `/api/posts` | Get all posts |
| `POST` | `/api/posts` | Create a post |
| `GET` | `/api/posts/{id}` | Get one post |
| `PUT` | `/api/posts/{id}` | Update a post |
| `DELETE` | `/api/posts/{id}` | Delete a post |
| `GET` | `/api/users/{id}` | Get a user profile |

The available endpoints may change as the project continues to grow.

## Testing the API

You can test the endpoints using Postman, Insomnia, or any tool that supports HTTP requests.

Example request to retrieve posts:

```bash
curl -X GET http://127.0.0.1:8000/api/posts \\
  -H "Accept: application/json"
```

For protected endpoints, include the authentication token in the request headers:

```text
Authorization: Bearer YOUR_ACCESS_TOKEN
Accept: application/json
```

## Useful Commands

Start the development server:

```bash
php artisan serve
```

Run migrations:

```bash
php artisan migrate
```

Reset and rebuild the database:

```bash
php artisan migrate:fresh
```

Clear Laravel caches:

```bash
php artisan optimize:clear
```

Run the test suite:

```bash
php artisan test
```

Create an API controller:

```bash
php artisan make:controller PostController --api
```

Create a model and migration:

```bash
php artisan make:model Post -m
```

## Project Structure

- `app/Http/Controllers` - API controllers
- `app/Http/Requests` - Request validation classes
- `app/Models` - Eloquent models
- `database/migrations` - MySQL table definitions
- `database/seeders` - Sample database records
- `routes/api.php` - RESTful API routes
- `config` - Application configuration

## Learning Goals

Because this is my first RESTful API project, I am using it to practice:

- Laravel MVC architecture
- REST API design
- HTTP methods and status codes
- JSON responses
- Request validation
- Authentication and authorization
- MySQL database design
- Eloquent relationships
- API testing with Postman
- Git and GitHub workflow

## Contributing

This is a personal learning project, but suggestions and improvements are welcome. Feel free to open an issue or submit a pull request.

## License

This project is open-sourced software licensed under the MIT license.
