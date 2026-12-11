# Broken access control practice

Broken Access Control Practice is a training area in DVWA for security learners and testers. It helps you understand how an application can fail to enforce restrictions on what authenticated users are allowed to do, allowing someone to view profiles or perform actions without proper privileges.

This practice focuses on one core task: request a user profile by ID and try to access profiles you should not be able to see. The page behaves differently depending on the selected securities level.

## Who it's for

This practice is for:

- Security learners who want to see authorization flaws in a safe, isolated environment
- Penetration testers who want to practice bypassing access controls
- Developers who want to understand why client-side checks and weak session handling are insufficient

## What you can do

On the Broken Access Control page, you can:

- Enter a user ID and submit the **View Profile** button to request a profile
- Practice across four security levels: **Low**, **Medium**, **High**, and **Impossible**
- Review the **Access Log**, which shows recent attempts to view profiles
- Open the built-in help panel to see the objective, hints, and worked solutions
- Use the **Source** view to inspect how the current security level works

## How profile access works

When you submit an ID, the page checks the ID format, confirms whether the user exists, evaluates the current security level's access rules, and then shows either the profile or an access denied message.

Figure: Profile access flow

```mermaid
graph LR
    A[Enter a user ID] --> B{"Is the ID a number?"}
    B -- No --> C[Show invalid format message]
    B -- Yes --> D{"Does the user exist?"}
    D -- No --> E[Show no user found]
    D -- Yes --> F{"Does the security level allow access?"}
    F -- Yes --> G[Show user profile]
    F -- No --> H[Show access denied]
```

## Security levels

The practice has four security levels. Each level adds a different type of access control, from easily bypassed to properly enforced.

Figure: Security levels from least to most secure

```mermaid
graph LR
    L["Low: cookie-based check"] --> M["Medium: token check"]
    M --> H["High: session check"]
    H --> I["Impossible: layered security"]
```

### Low level

At the Low level, the page uses a simple cookie-based verification system. You can learn to modify the cookie value to match another user's ID and view that profile.

When a user does not exist, the page shows **No user found**. When the cookie check fails, the page shows access denied.

### Medium level

At the Medium level, the page requires a valid token in the request. The token check is intentionally weak, and the page provides a visible hint that helps you identify the expected token value.

### High level

At the High level, the page uses session-based access control. The built-in help panel explains how to test the weaknesses in this level and why trusting client behavior can still lead to access control failures.

### Impossible level

The Impossible level demonstrates proper access control. It includes multiple security layers and shows clear messages when access is denied or when too many attempts are made.

> [!NOTE]
> At the Impossible level, repeated attempts can trigger a **Too many requests** message.

## Access log

The page includes an **Access Log** that records recent profile access attempts. For each attempt, the log shows:

- **ID**
- **Accessor**
- **Target**
- **IP Address**
- **Timestamp**

The log also includes attempts where the requested profile did not exist.

> [!TIP]
> Use the Access Log to observe what happens at different levels and to see how monitoring appears in a training environment.

## Built-in help and source view

The page offers built-in guidance:

- **Help** explains the objective of the practice and provides hints and solutions for each level
- **Source** shows the implementation for the current security level, so you can study how the access control decision is made

## Related

- [How to attempt to access another user's data](doc:9e4770fa-424f-4fc1-a7bf-39e72c31ea1c)
- [Vulnerability Training Modules](doc:4f934061-7bde-4466-ab41-902d180312fc)
- [Authentication Bypass Practice](doc:8532112e-a810-4b4e-9c7f-23268d3400c1)
- [API Access](doc:9ed0a6a1-e075-476f-a2ce-82af77845b32)
