# Getting started with DVWA

DVWA (Damn Vulnerable Web Application) is a deliberately vulnerable PHP and MariaDB web application for practicing web security in a controlled environment. It includes many common vulnerability modules, each with four difficulty levels: **low**, **medium**, **high**, and **impossible**. You can use DVWA to test security tools, learn exploitation techniques, or understand how web applications are secured.

> [!WARNING]
> DVWA is intentionally vulnerable. Do not upload it to a public web folder or any internet-facing server. Run it only on an isolated virtual machine or local Docker container. If you expose DVWA to the internet, your machine may be compromised.

## Stay safe before you begin

Use one of these isolated setups:

Figure: Safe DVWA setup paths

```mermaid
graph LR
    A["You have Docker?"] -->|Yes| B["Run local Docker container"]
    A -->|No| C["Use VirtualBox or VMware with NAT"]
    B --> D["Access DVWA at localhost only"]
    C --> D
```

For a deeper walkthrough of the container path, see [How to Install and Run DVWA Using Docker](doc:01fd3dd0-bdd2-40b5-91eb-4c26eb71937e).

## What you need before you start

You have two practical ways to run DVWA locally:

- **Docker (recommended):** Docker and Docker Compose installed. Docker Desktop includes both. Use the official DVWA Docker guide for exact steps.
- **Manual web server setup:** A local Apache web server, a recent PHP version, and MariaDB or MySQL. A virtual machine with NAT networking or a local XAMPP installation on Windows works well.

You do not need to modify the application itself to begin. The default login is already set up.

## Launch DVWA

## Set up the database on first run

DVWA checks whether the database tables exist. If they do not, you are taken to the setup page automatically. To initialize the database:

1. From the menu, select **Setup DVWA** or **Setup / Reset DB**.
2. Select **Create / Reset Database**.
3. Wait for DVWA to create the tables, then return to the login page.

Figure: First-run database setup flow

```mermaid
graph LR
    A["Start DVWA"] --> B{"Database ready?"}
    B -- No --> C["Open Setup DVWA"]
    C --> D["Click Create / Reset Database"]
    D --> E["Return to login"]
    B -- Yes --> E
```

If database setup fails, see [Troubleshooting Common DVWA Setup and Login Issues](doc:13bebaac-817e-44d2-886d-b7dbdaf610c6).

## Log in with the default account

DVWA ships with a default administrator account. Use it only in your isolated lab; the default password is intentionally easy to guess.

1. Open the login page.
2. In the **Username** field, enter `admin`.
3. In the **Password** field, enter `password`.
4. Select **Login**.

You are now logged in as the administrator. The main menu appears with a list of vulnerability modules and settings.

For more about the meaning of terms like security level and vulnerability module, see the [Glossary of DVWA Terms](doc:aad676cd-78d5-4660-8763-79dcae0740cc).

## Choose a security level

Before starting a challenge, select the difficulty you want to practice. The security level changes how vulnerable the module is.

1. From the main menu, select **DVWA Security**.
2. In the **Security Level** dropdown, choose **low**, **medium**, **high**, or **impossible**.
3. Select **Submit**.
4. You see a confirmation such as “Security level set to low”.

Figure: Security level options

```mermaid
graph LR
    A["Security Level"] --> low["Low: no protections"]
    A --> medium["Medium: flawed protections"]
    A --> high["High: harder bad practices"]
    A --> impossible["Impossible: secure reference"]
```

Each level represents a different teaching point:

- **Low**, completely vulnerable, no security measures.
- **Medium**, some attempted security, but flawed.
- **High**, harder or alternative bad practices.
- **Impossible**, a secure implementation meant for comparison with the vulnerable versions.

For step-by-step instructions on changing the level later, see [How to Change a Challenge's Security Level](doc:53658c1d-11f5-4140-a837-f3e5c4104620).

## Open your first vulnerability module

From the main menu, select any module such as **Brute Force**, **SQL Injection**, or **XSS (Stored)**. The module page opens with its challenge area and any available help or source buttons.

Figure: Main menu navigation example

```mermaid
graph LR
    A["Main menu"] --> B["Brute Force"]
    A --> C["Command Injection"]
    A --> D["SQL Injection"]
    A --> E["XSS Stored"]
    B --> F["Challenge area"]
    C --> F
    D --> F
    E --> F
```

For an overview of all training modules, see [Vulnerability Training Modules](doc:4f934061-7bde-4466-ab41-902d180312fc).

## Use help and view source buttons

On many module pages, two buttons appear near the bottom: **View Help** and **View Source**.

1. Open a vulnerability module.
2. Select **View Help** to open a popup with instructions for the current challenge.
3. Close the popup, then select **View Source** to open a popup showing the source code for the module at the current security level.
4. Change the security level and repeat to see how the source changes.

Figure: Help and source button actions

```mermaid
graph LR
    A["Open module"] --> B["Click View Help"]
    A --> C["Click View Source"]
    B --> D["Read instructions"]
    C --> E["Review code for current level"]
```


Now that you can log in and start a challenge, learn more about how DVWA organizes its training in [Key Concepts: Security Levels, Modules and Challenges](doc:b97278e5-b760-4de8-824a-83fe4a884b98). For common setup questions, see the [Frequently Asked Questions](doc:39ae587d-41e1-4465-a7d8-0fa3d1c1d5bb). If you run into problems, start with [Troubleshooting Common DVWA Setup and Login Issues](doc:13bebaac-817e-44d2-886d-b7dbdaf610c6).
