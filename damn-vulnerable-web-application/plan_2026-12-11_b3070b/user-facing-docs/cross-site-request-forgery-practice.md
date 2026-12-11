# Cross-Site request forgery practice

Cross-Site Request Forgery (CSRF) Practice is a training module in the Damn Vulnerable Web Application (DVWA). It gives you a safe environment to experiment with CSRF attacks, a type of attack that tricks an authenticated user into performing an unwanted action. In this module, the action is changing the current user's password.

The goal is to make the current user change their own password without realizing it. You craft a link or page that causes the victim's browser to submit a password-change request while the victim is logged in.

## Who it's for

This module is for security learners and testers who want to:

- Understand how CSRF attacks work in practice.
- Practice building links and pages that trigger unintended password changes.
- Compare the effects of weak and strong CSRF defenses.
- Learn how CSRF can combine with other vulnerabilities.

## What you can practice

On the CSRF practice page, you work with a password-change form under the heading **Change your admin password**. The form includes:

- **New password**
- **Confirm new password**
- **Change**
- **Test Credentials**

The **Test Credentials** button opens a separate window where you can enter a username and password to see if that combination is valid. This can help you confirm which credentials an attack should target.

At the **Impossible** level, the form also includes **Current password**.

Figure: Overall practice flow
```mermaid
graph LR
    A[Pick security level] --> B[Log in as target]
    B --> C[Build malicious link]
    C --> D[Target opens link]
    D --> E[Observe password change]
```

The core outcome you practice is making an authenticated user's password change without their knowledge. You can repeat this across the different security levels to see which defenses block the attack.

## Security levels

The practice page adjusts its protection based on the security level you select. Each level introduces a different CSRF defense that you need to understand or bypass.

Figure: CSRF defense ladder
```mermaid
graph LR
    Low["Low: no CSRF protection"] --> Medium["Medium: checks request source"]
    Medium --> High["High: requires security token"]
    High --> Impossible["Impossible: current password"]
```

### Low level

At the Low level, there is no CSRF protection. A crafted link can change the current user's password as long as the two new password values match. This level shows the basic CSRF vulnerability.

### Medium level

At the Medium level, the app checks where the password-change request came from. The developer assumed that any request matching the current domain is trustworthy. In practice, you may need to combine this CSRF attack with another vulnerability, such as [Cross-Site Scripting (XSS) Practice](doc:eb24b125-c5a4-4661-ab4b-04756851c7eb), to make the request appear to come from a trusted location.

### High level

At the High level, the app adds an anti-CSRF security token. To change the password, you must provide a valid token. The High level also offers a bonus challenge: you can submit the password change in a structured machine-readable format, with the security token supplied in a dedicated request field.

### Impossible level

At the Impossible level, the app requires the current password in addition to the new password, the confirmation, and a security token. Because an attacker typically does not know the current password, this level blocks the CSRF attack.

## Feedback messages

After you submit the password-change form, the page shows a message that helps you understand the result:

- **Password Changed.** appears when the new passwords match and any required checks pass.
- **Passwords did not match.** appears when the two new password fields do not match.
- **That request didn't look correct.** appears at the Medium level when the request-source check fails.
- **Passwords did not match or current password incorrect.** appears at the Impossible level when the new passwords don't match or the current password is wrong.

These messages tell you whether your CSRF attempt succeeded or was blocked.

## Browser behavior and limitations

Modern browsers are increasingly setting a cookie behavior called **SameSite** to **Lax**. This change can block some types of CSRF attacks automatically. As a result, this practice lab may behave differently depending on the browser you use. If a traditional external link attack does not work, you can try storing the malicious content within the app itself, for example through the [Cross-Site Scripting (XSS) Practice](doc:eb24b125-c5a4-4661-ab4b-04756851c7eb) module.

## Related pages

- [How to craft malicious link to change victim's password](doc:4d73cede-52eb-4d49-a420-5367ced0f3c7)
- [Vulnerability Training Modules](doc:4f934061-7bde-4466-ab41-902d180312fc)
- [Cross-Site Scripting (XSS) Practice](doc:eb24b125-c5a4-4661-ab4b-04756851c7eb)
