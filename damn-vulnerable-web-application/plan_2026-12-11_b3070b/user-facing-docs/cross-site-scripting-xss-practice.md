# Cross-Site scripting (XSS) practice

Cross-Site Scripting (XSS) Practice is a browser-based training module that helps you understand how scripts injected into a trusted site can run in another person's browser. The featured exercise is a stored XSS guestbook. When you submit a **Name** and **Message**, the application saves your entry and displays it with other guestbook entries. At lower security levels, active scripts stored in entries can run in the browser.

> [!NOTE]
> Stored XSS entries remain in the guestbook until you select **Clear Guestbook**. Clearing removes all guestbook entries.

## Who it's for

This practice is for security learners, testers, and anyone who wants to understand how XSS payloads behave in a safe training environment. It is especially useful for:

- People learning how browsers execute script content from untrusted input
- Testers who want to observe how different input filters change behavior
- Anyone preparing to identify and explain XSS vulnerabilities

## What you can do

In the stored XSS exercise, you can:

- Choose a security level before attempting the exercise
- Enter a **Name** and a **Message**
- Select **Sign Guestbook** to store your entry
- See how stored entries appear in the guestbook
- Select **Clear Guestbook** to remove all entries
- Use the built-in help to see an objective and hints for each security level

The built-in help states the exercise objective as: redirect everyone to a web page of your choosing.

## How the stored XSS exercise works

The following diagram shows the main flow from opening the practice to seeing the result.

Figure: Stored XSS practice flow

```mermaid
graph LR
    A[Open stored XSS practice] --> B[Select a security level]
    B --> C[Enter Name and Message]
    C --> D[Select Sign Guestbook]
    D --> E[Entry is stored in guestbook]
    E --> F[Guestbook displays entries]
    F --> G[Browser runs any active scripts]
    F --> H[Select Clear Guestbook]
    H --> I[All entries are removed]
```

The **Name** field accepts up to 10 characters, and the **Message** field accepts up to 50 characters. Both fields are marked as required.

## Security levels and what changes

The application's security level setting controls how submitted input is handled. The exercise provides four levels:

| Security level | Behavior when you submit a guestbook entry |
| --- | --- |
| Low | The guestbook accepts and displays both fields without removing script content, so scripts can run. |
| Medium | The **Message** field is made safe, but the **Name** field only removes a lowercase script tag. Mixed-case script text can still run. |
| High | The **Message** field is made safe, and the **Name** field removes script-like text. HTML event attributes can still run in the name area. |
| Impossible | Both fields are escaped so scripts cannot execute, and the sign-in request must include a valid session token. |

Figure: Security levels in order of increasing protection

```mermaid
graph LR
    Low[Low security level] --> Medium[Medium security level]
    Medium --> High[High security level]
    High --> Impossible[Impossible security level]
```

## Benefits

- Practice XSS in a controlled, isolated training environment
- See how input filtering changes script execution across security levels
- Learn why trusting browser input without validation or encoding is dangerous
- Understand how stored XSS persists and can affect later visitors
- Build confidence in identifying and explaining XSS behavior

## Limits

- The stored XSS exercise uses two text fields only: **Name** and **Message**
- The **Name** field is limited to 10 characters
- The **Message** field is limited to 50 characters
- **Clear Guestbook** removes all guestbook entries, not individual entries

## Related

- [Vulnerability Training Modules](doc:4f934061-7bde-4466-ab41-902d180312fc)
- [How to attempt reflected XSS via URL parameter](doc:b6cbced2-0908-455d-a219-e32ec3ce9e9b)
- [Content Security Policy Bypass Practice](doc:b7bb4738-1638-4074-87ee-82f5576d77cb)
- [JavaScript Attacks Practice](doc:074b195e-41a5-42ed-975b-a6a9420723a0)
