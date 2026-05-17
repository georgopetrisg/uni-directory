# Uni Directory

A web application for managing university department data - students, professors, and courses.

Developed as part of the **Databases I** course at the **Department of Informatics, Ionian University**.

---

## Features

- Browse students, professors, and courses per department
- View detailed profiles with linked relationships (supervising professors, supervised students, attended/examined courses, theses)
- Add and edit students, professors, and courses
- Filter students by type (Undergraduate, Postgraduate, PTC)
- Manage course prerequisites

---

## Tech Stack

- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP
- **Database:** MySQL 8
- **Infrastructure:** Docker & Docker Compose
- **Database UI:** phpMyAdmin

---

## Setup

### Prerequisites

- [Docker](https://www.docker.com/) and Docker Compose installed

### Steps

1. **Clone the repository**

   ```bash
   git clone https://github.com/georgopetrisg/uni-directory
   cd uni-directory
   ```

2. **Start the services**

   ```bash
   docker compose up -d
   ```

   This will start three containers:
   | Service | URL |
   |---|---|
   | Web app (PHP) | http://localhost:8080 |
   | phpMyAdmin | http://localhost:8081 |

3. **Database**

   The database is automatically initialised from `database/uni_directory.sql` on first run. No manual import is needed.

   > Sample data was generated using [random-name-generator.com](https://www.random-name-generator.com/) and contains no real personal information.

4. **Open the app**

   Navigate to [http://localhost:8080](http://localhost:8080) in your browser.

### Database credentials

| Field | Value |
|---|---|
| Host | `db` |
| Database | `uni_directory` |
| User | `user` |
| Password | `password` |

> These are local development credentials defined in `docker-compose.yml`. They are safe to use as-is for running the app locally but should be changed before any public/production deployment.

### Stopping the app

```bash
docker compose down
```

To also remove the database volume:

```bash
docker compose down -v
```
