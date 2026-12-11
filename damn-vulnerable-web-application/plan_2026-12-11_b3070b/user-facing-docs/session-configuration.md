# Session and configuration

Session & Configuration is the part of DVWA that controls how you sign in, how challenging each exercise is, and how the application looks while you work. It applies to everyone who uses the training lab, from first-time learners to administrators.

## Who it is for

Session & Configuration supports every DVWA user:

- **Learners** who need to sign in, keep an active session, and choose a difficulty level for each exercise.
- **Administrators** who set up the environment, reset the database when needed, and control the default behavior for fresh visitors.
- **Theme-conscious users** who prefer either a light or dark interface.

## Core capabilities

With Session & Configuration, you can:

- Sign in using a demo account and keep a signed-in session while you move between training modules.
- Choose one of four security levels: `low`, `medium`, `high`, or `impossible`.
- Switch between light and dark appearance using the theme toggle.
- See your current username, security level, locale, and SQLi database in the information area after signing in.
- Use the `admin` account to see an additional training module: **Authorisation Bypass**.

## Signing in and staying signed in

When you sign in, DVWA checks your username and password, opens a session, and remembers who you are until you sign out or the session ends.

Figure: Signing in to DVWA

```mermaid
graph LR
    A[Enter username and password] --> B[App checks both fields are filled]
    B --> C[App verifies setup is complete]
    C --> D{"Do credentials match?"}
    D -- Yes --> E[Store username in session]
    E --> F[Go to Home]
    D -- No --> G[Show Login failed]
```

After a successful sign-in, the main menu expands to show training modules, **DVWA Security**, **PHP Info**, and **Logout**. Until you sign in, the menu only shows **Setup DVWA** and **Instructions**.

For the full step-by-step sign-in process, see [How to login to DVWA](doc:f237903c-d751-4b17-a7c2-a97d6fa009d0).

### Demo accounts

During database setup, DVWA creates these standard sign-in accounts:

| Username | Password |
| --- | --- |
| `admin` | `password` |
| `gordonb` | `abc123` |
| `1337` | `charley` |
| `pablo` | `letmein` |
| `smithy` | `password` |

## Choosing a security level

Your security level controls both the difficulty of each vulnerability exercise and how strictly the session cookie is protected. You can change the level from **DVWA Security** after signing in.

Figure: How the security level affects session cookies

```mermaid
graph LR
    A[Current security level] --> B{"Is the level impossible?"}
    B -- Yes --> C[Use HttpOnly and Strict cookie flags]
    C --> D[Regenerate the session ID]
    B -- No --> E[Use standard cookie settings]
    E --> F[Keep the current session ID]
```

The four available levels are `low`, `medium`, `high`, and `impossible`. If no valid level has been chosen yet, DVWA applies the configured default. If the configured default is not valid, the level falls back to `impossible`.

At `impossible`, the application adds stricter protections to the session cookie and issues a new session identifier. At lower levels, it deliberately keeps the existing identifier. This difference is intentional and is part of the learning experience.

For steps to change the level, see [How to Change a Challenge's Security Level](doc:53658c1d-11f5-4140-a837-f3e5c4104620).

## Theme and locale

The header includes a theme icon that toggles the interface between light and dark. The default appearance is light. Your choice is remembered in a browser cookie.

After signing in, the information area also shows your locale. The supported locale values are English and Chinese.

## What administrators can control

Administrators can prepare the environment through the **Setup / Reset DB** menu item. This creates the database, loads the demo accounts, and resets the training data when needed.

The application can also be configured with a default security level. If you have not chosen a level yet, the default is used automatically. In addition, administrators can disable authentication for specific training scenarios. When authentication is disabled, DVWA treats every visitor as signed in and uses the default security level.

## Limits to know

- Security level choices are limited to exactly `low`, `medium`, `high`, and `impossible`.
- Theme choices are limited to light and dark.
- A signed-in session cookie has a maximum lifetime of 24 hours.
- The standard database setup supports MySQL and MariaDB. If you try to use PostgreSQL, the application shows a message that PostgreSQL is not currently supported.

## Related

- [Getting Started with DVWA](doc:8db6fde1-36d3-4c77-944f-ed94171e76f6)
- [Key Concepts: Security Levels, Modules and Challenges](doc:b97278e5-b760-4de8-824a-83fe4a884b98)
- [How to login to DVWA](doc:f237903c-d751-4b17-a7c2-a97d6fa009d0)
- [How to Change a Challenge's Security Level](doc:53658c1d-11f5-4140-a837-f3e5c4104620)
- [Troubleshooting Common DVWA Setup and Login Issues](doc:13bebaac-817e-44d2-886d-b7dbdaf610c6)
