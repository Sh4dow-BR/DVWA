# Open redirect practice

Open Redirect Practice is a browser-based training exercise for security learners and testers. It lets you explore an open redirect: a weakness where a link that appears to go to a trusted page can be changed so the visitor is sent somewhere unexpected. You use the exercise inside the deliberately vulnerable training application, so you can practice safely.

## Who it is for

This practice is for people learning web security and for testers who want to demonstrate or understand unvalidated redirects. You do not need to be a developer; the exercise focuses on observing how link destinations behave under different restrictions.

## What you can do

- Open the Open Redirect page and view two links, **Quote 1** and **Quote 2**, which normally lead to short hacker-themed quotes.
- Try to alter where the links send you. Each link carries a destination value that the page uses to decide where to forward the visitor.
- See how the exercise behaves when the security level is set to **Low**, **Medium**, **High**, or **Impossible**.
- Use the built-in help and the related reference material to understand the risk and common protections.

## How the security levels change the exercise

The page checks the current security level before deciding how much freedom you have over the link destination.

- **Low**: The page accepts any destination you supply. You can make the link send you anywhere.
- **Medium**: The page rejects destinations that begin with `http://` or `https://`. It still accepts destinations inside the same site or a protocol-relative address such as `//example.com`.
- **High**: The page only allows destinations whose text includes `info.php`. A destination can still contain `info.php` as part of a longer web address, so this check does not fully prevent off-site redirects.
- **Impossible**: The page uses known numeric IDs rather than a free-form destination. Only the predefined IDs are available, so you cannot supply an arbitrary website.

Figure: Security level response for open redirect links

```mermaid
graph LR
    A[Open the Open Redirect page] --> B[Choose Quote 1 or Quote 2]
    B --> C{Current security level}
    C -->|Low| D[Any destination accepted]
    C -->|Medium| E["Rejects http:// and https://"]
    C -->|High| F["Only pages with info.php"]
    C -->|Impossible| G[Only known numeric targets]
    D --> H[Observe where the link sends you]
    E --> H
    F --> H
    G --> H
```

## Why open redirects matter

An open redirect is useful to attackers because it can turn a trusted starting link into a step toward a malicious site. A visitor might click a link that first goes to a site they trust, then gets forwarded to a fake page that asks for login details, payment information, or other sensitive data.

Figure: How an open redirect can work in a real-world attack

```mermaid
graph LR
    A[Visitor opens a link] --> B[Trusted site receives the request]
    B --> C[Trusted site forwards to an attacker-controlled page]
    C --> D[Attacker page asks for login or payment details]
```

The Open Redirect page includes additional reading from OWASP, WSTG, and CWE-601, which describe open redirect risks and testing guidance.

## Next steps

- Read the broader [Vulnerability training modules overview](doc:4f934061-7bde-4466-ab41-902d180312fc) to see how this practice fits into the full set of exercises.
- Follow the [guided attempt for the open redirect exercise](doc:249a9811-447f-46db-b66f-c0b24820a47e) for a step-by-step walkthrough.
