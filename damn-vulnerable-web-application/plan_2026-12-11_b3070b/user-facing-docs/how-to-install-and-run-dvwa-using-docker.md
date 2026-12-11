# How to install and run DVWA using docker

This guide walks you through running Damn Vulnerable Web Application (DVWA) locally with Docker. When you finish, you'll have a working DVWA instance reachable only from your own lab computer, ready for security practice in an isolated environment.

> [!WARNING]
> DVWA is intentionally vulnerable. Never expose it to the internet or run it on a public server. Keep it isolated to your own machine or a lab network.

## Prerequisites

Before you start, make sure you have:

- **Docker** and **Docker Compose** installed. If you use Docker Desktop, both are included. On Linux with Docker Engine, follow Docker's installation guide.
- A terminal or command prompt.
- A willingness to run DVWA only in an isolated, private environment.

## Step 1: Confirm docker is available

Open a terminal and run these two commands to verify Docker and Docker Compose are installed:

`docker version`

`docker compose version`

You should see version information for both. If you see a "command not found" message, install or start Docker first.

## Step 3: Start the containers

Run this command from inside the DVWA folder:

`docker compose up -d`

This pulls or builds the image as needed and starts both DVWA and its database container. The `-d` flag runs everything in the background.

Figure: Install and launch flow

```mermaid
graph LR
    A[Verify Docker] --> B[Get DVWA files]
    B --> C[Run docker compose up -d]
    C --> D["Open http://localhost:4280"]
    D --> E[Click Setup DVWA]
    E --> F[Create or Reset Database]
    F --> G[Log in with admin password]
    G --> H[Use DVWA]
```

## Step 5: Complete database setup

The first time you open DVWA, you need to create its database. On the main screen, click **Setup DVWA**.

Then click **Create / Reset Database**.

DVWA creates the required database tables and initial data. You only need to do this once.

## Step 6: Log in with the default credentials

After the database is set up, go to the DVWA login page. If you are not taken there automatically, open `http://localhost:4280/login.php`.

Enter:

- **Username:** `admin`
- **Password:** `password`

Click **Login**.

You should now see the DVWA dashboard with the home page and a menu of vulnerability training modules.

Figure: First-run login and dashboard check

```mermaid
stateDiagram-v2
    [*] --> Setup
    Setup --> DatabaseCreated: Create / Reset Database
    DatabaseCreated --> Login
    Login --> Dashboard: valid admin credentials
    Login --> Login: invalid credentials
    Dashboard --> [*]
```

## Step 7: Stop and remove the containers safely

When you're done, stop and remove the containers to free resources and keep DVWA off your machine until you need it again:

`docker compose down`

This removes the DVWA containers and network but keeps the database data volume, so your work is preserved next time you start it.

If you only want to stop temporarily without removing the containers, use:

`docker compose stop`

To start them again later, run:

`docker compose up -d`

## Common issues and how to resolve them

The flow below summarizes common setup problems and how to recover.

Figure: Common DVWA Docker issues decision flow

```mermaid
graph LR
    A[Problem after start] --> B{"Database connection error?"}
    B -- Yes --> C["Wait a few moments, reload setup page"]
    B -- No --> D{"Missing configuration file?"}
    D -- Yes --> E[Copy the sample configuration and restart]
    D -- No --> F{"Port conflict?"}
    F -- Yes --> G[Change the port mapping and restart]
```

### Database connection errors

If DVWA says it cannot connect to the database, the database container may still be starting. Wait a few seconds, then reload the setup page and click **Create / Reset Database** again.

You can check container logs with:

`docker compose logs`

This shows the combined DVWA and database logs, which often reveal why a connection failed.

### Missing configuration file

The standard pulled image includes the default configuration automatically. If you build locally and see a message about a missing configuration file, copy the sample configuration into place before starting:

`cp config/config.inc.php.dist config/config.inc.php`

Then run `docker compose up -d` again.

## Related

- [Getting Started with DVWA](doc:8db6fde1-36d3-4c77-944f-ed94171e76f6)
- [How to login to DVWA](doc:f237903c-d751-4b17-a7c2-a97d6fa009d0)
- [Key Concepts: Security Levels, Modules and Challenges](doc:b97278e5-b760-4de8-824a-83fe4a884b98)
- [Vulnerability Training Modules](doc:4f934061-7bde-4466-ab41-902d180312fc)
- [Troubleshooting Common DVWA Setup and Login Issues](doc:13bebaac-817e-44d2-886d-b7dbdaf610c6)
