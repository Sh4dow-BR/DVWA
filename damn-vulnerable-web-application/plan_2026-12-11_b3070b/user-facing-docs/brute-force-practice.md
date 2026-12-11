# Brute force practice

Brute Force Practice is a browser-based security training exercise in DVWA. It gives you a simulated login page that is intentionally vulnerable to password guessing. You try to discover the administrator's password by submitting many candidate passwords, and you can also attempt the other four user passwords for extra practice.

This practice is for security learners and testers who want to understand how brute-force attacks work, how common defenses slow them down, and what stronger protections look like.

## What you can do

On the Brute Force Practice page, you can:

- Enter a username and password into the login form.
- Select **Login** to submit your attempt.
- See either a welcome message with the account's avatar when the login succeeds, or a **Username and/or password incorrect.** message when it fails.
- Change the security level to practice against different defenses.
- View **More Information** links to external references on brute-force attacks.

The login page appears under the heading **Vulnerability: Brute Force**.

## Security levels

Brute Force Practice includes four security levels. Each level changes how the login response behaves after a failed attempt.

Figure: Brute force difficulty levels

```mermaid
graph LR
    A["Low: unlimited attempts"] --> B["Medium: 2 second delay"]
    B --> C["High: token and random delay"]
    C --> D["Impossible: account lockout"]
```

### Low

The login page allows unlimited password attempts and gives immediate feedback. There is no added wait after a failed login.

### Medium

Each failed login adds a 2 second delay before the result appears. This slows down automated guessing but does not stop it.

### High

This level introduces an extra security token with each login attempt and a short random delay after failed logins. These defenses make automated attacks require more work, but they do not fully prevent brute forcing.

### Impossible

This level adds account lockout protection. After three failed login attempts within 15 minutes, the account is locked. While locked, even a correct password returns the same generic failure message, which helps prevent an attacker from confirming whether an account exists.

Figure: Account lockout behavior at the impossible level

```mermaid
stateDiagram-v2
    [*] --> Active
    Active --> Active: failed login
    Active --> Locked: 3 failed logins within 15 minutes
    Active --> LoggedIn: valid login and not locked
    Locked --> Locked: any login shows generic failure
    Locked --> Active: 15 minutes pass
    LoggedIn --> [*]
```

If a user successfully logs in after a previous lockout, the page shows a warning that someone may have been brute-forcing the account, along with the number of failed attempts and the last login attempt time.

> [!WARNING]
> Repeatedly failing logins at the impossible level can lock a training account and block legitimate sign-ins. In a real system, a similar lockout could be abused to deny access, so stronger defenses might need additional protections such as blocking the attacker's IP address, country, or user agent.

## Why use this practice

Brute Force Practice helps you:

- Test password guessing and dictionary-style attacks in a safe environment.
- Understand how weak passwords make brute-force attacks easier.
- Learn how delays, security tokens, and account lockouts change the difficulty of an attack.
- Recognize that account lockout can create a denial-of-service risk if applied alone.

This practice fits into the larger set of vulnerability training modules in DVWA. For step-by-step instructions on carrying out a dictionary attack, see [How to attempt dictionary attack on login form](doc:f0a15110-763f-46af-95bb-455fd0c9e028).

## Related

- [Vulnerability Training Modules](doc:4f934061-7bde-4466-ab41-902d180312fc)
- [How to attempt dictionary attack on login form](doc:f0a15110-763f-46af-95bb-455fd0c9e028)
