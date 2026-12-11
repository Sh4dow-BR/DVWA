# Key concepts: Security levels, modules and challenges

DVWA organizes its training around a simple progression: you pick a vulnerability module, practice it at a security level, and then increase the difficulty as your skills improve. This page explains the mental model behind that progression.

## Security levels explained

A security level controls how much protection is built into every challenge page. When you change the level on the **DVWA Security** page, the change applies across the entire lab, not just one module.

The four levels are ordered from easiest to exploit through to secure:

- **Low**, completely vulnerable, with no security measures at all. This level shows how web application vulnerabilities appear through bad coding practices and is the best place to learn basic exploitation techniques.
- **Medium**, demonstrates bad security practices where a developer tried, but failed, to secure the application. It gives you a chance to refine your exploitation techniques.
- **High**, an extension of medium with harder or alternative bad practices. Exploitation may not be as extensive, similar to many Capture The Flag (CTF) competitions.
- **Impossible**, designed to be secure against all vulnerabilities. Use this level to compare vulnerable code against secure code. Before DVWA version 1.9, this level was called **high**.

Figure: Security levels from most vulnerable to most secure

```mermaid
graph LR
    A["Low: no security"] --> B["Medium: failed security"]
    B --> C["High: harder bad practices"]
    C --> D["Impossible: secure"]
```

You can switch levels at any time from the **DVWA Security** page. To learn how, see [How to Change a Challenge's Security Level](doc:53658c1d-11f5-4140-a837-f3e5c4104620).

## What a vulnerability module is

A vulnerability module is a self-contained practice area for one type of web vulnerability. Examples include:

- Brute Force
- SQL Injection
- Cross-site scripting (XSS)
- File Upload
- CSRF
- Command Injection
- Cryptography

Each module appears as its own entry in the main menu. When you open a module, DVWA automatically shows you the version of that challenge that matches your current security level. The same module can therefore behave very differently at low and impossible levels.

Figure: How you work through a challenge module

```mermaid
graph LR
    A[Open a module from menu] --> B[Page loads with current level]
    B --> C[Attempt the challenge]
    C --> D{"Want harder?"}
    D -- Yes --> E[Change security level]
    E --> B
    D -- No --> F[Review Help or View Source]
    F --> C
```

For a full overview of the available modules, see [Vulnerability Training Modules](doc:4f934061-7bde-4466-ab41-902d180312fc).

## Help and view source buttons

Each challenge page includes two learning aids:

- **View Help**, opens context-specific guidance about the vulnerability and what you are expected to do.
- **View Source**, opens the underlying code for the current security level, so you can compare how the vulnerable version differs from the secure version.

The pedagogical purpose is comparison. Start at low to see the vulnerable behavior clearly, then move to a higher level and use **View Source** to understand what changed and why it blocks the attack.

## Sessions, tokens, and the authenticated page lifecycle

DVWA requires you to be logged in before you can open any practice module or the **DVWA Security** page. If you are not logged in, DVWA redirects you to the login page.

When you submit the security-level form, a hidden confirmation token is included. DVWA checks this token to make sure the change you are making matches your current session. If the token does not match, DVWA shows an error and returns you to the form without applying the change.

Figure: Signing in and changing the security level

```mermaid
graph LR
    A[Open any protected page] --> B{"Logged in?"}
    B -- No --> C[Go to login page]
    C --> D[Log in]
    D --> A
    B -- Yes --> E[Open security level form]
    E --> F[Form includes hidden token]
    F --> G[Submit form]
    G --> H{"Token matches?"}
    H -- No --> I[Show error and reload]
    H -- Yes --> J[Save new level and reload]
    J --> E
```

The session also remembers your username and locale, so you can move between pages without logging in again. For more detail on session and configuration behavior, see [Session & Configuration](doc:b2651528-54cb-466b-a0d1-8f6a503c3f35).

## How the API lab fits in

The main vulnerability menu includes an **API** entry as its own challenge page, separate from the browser-based modules listed above. Like the other entries, it appears in the authenticated vulnerability menu and follows the same overall challenge-selection pattern.

## Related

- [Getting Started with DVWA](doc:8db6fde1-36d3-4c77-944f-ed94171e76f6)
- [Vulnerability Training Modules](doc:4f934061-7bde-4466-ab41-902d180312fc)
- [How to Change a Challenge's Security Level](doc:53658c1d-11f5-4140-a837-f3e5c4104620)
- [Glossary of DVWA Terms](doc:aad676cd-78d5-4660-8763-79dcae0740cc)
- [Session & Configuration](doc:b2651528-54cb-466b-a0d1-8f6a503c3f35)
