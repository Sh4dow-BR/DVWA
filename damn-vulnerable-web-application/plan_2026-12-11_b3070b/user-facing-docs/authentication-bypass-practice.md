# Authentication bypass practice

Authentication Bypass Practice is DVWA's hands-on module for learning how missed access checks can let a non-admin user reach admin-only features. In DVWA, this practice appears as the **Authorisation Bypass** challenge. The user management system is designed to be used only by the admin account, and your goal is to reach its features while logged in as a different user.

## Who it's for

This practice is for security learners and testers who want to improve how they find access-control gaps. It's especially useful if you need to test all the hidden calls an application makes, not just the visible pages.

## What you can practice

The module centers on a user manager that lists registered users and lets an admin update their details. When you open it as an admin, you see a table with columns for:

- ID
- First name
- Surname
- Update action

Your challenge is to reach those same abilities with a non-admin account. A second user is provided for this purpose: **gordonb** with the password **abc123**.

The practice is available at four security levels: low, medium, high, and impossible. Each level adds more protection, and each one shows a different way that a missed check can be found.

## Security levels and what to look for

The diagram below shows the main path through the practice as the security level increases.

Figure: Authorisation Bypass challenge flow by security level

```mermaid
flowchart LR
    A[Log in as gordonb] --> B{Choose security level}
    B -->|Low| C[Open admin page directly]
    B -->|Medium| D[Request user data directly]
    B -->|High| E[Send update request directly]
    B -->|Impossible| F[All tested calls check admin]
```

### Low level

Non-admin users do not see the **Authorisation Bypass** menu option. The missing menu item is not enough protection. You can try going directly to the Authorisation Bypass page as if you already had the link.

### Medium level

The visible page is now blocked for non-admin users. However, the background request that fills the user table may still be accessible. Watch how the page loads as the admin, then try to repeat that data request as a non-admin user.

### High level

The page and the user-data request are both protected. The update action, however, can still be called directly. Instead of relying on the page to provide a form, try sending your own update request with changed details for a user.

### Impossible level

At this level, all the authorization checks that the practice tests should be in place. The challenge still warns you not to assume the page is completely secure: there may be unrelated issues that are not part of the authorization bypass exercise.

## Benefits

Working through this module helps you learn to:

- Look behind visible menus and pages for direct access paths
- Test background data requests, not only the page itself
- Check update actions and other write operations, not just reading data
- Understand why every user action needs its own authorization check

By completing the practice, you should be able to identify where an application relies on hiding a feature instead of enforcing access, and where an update action may be left unprotected.

> [!NOTE]
> The challenge is to test every call the page makes while logged in as admin and then reproduce those calls as a non-admin user. The high level focuses on the update action, which is often missed even when viewing and data-loading are protected.

## Related

- [Key Concepts: Security Levels, Modules and Challenges](doc:b97278e5-b760-4de8-824a-83fe4a884b98)
- [How to Change a Challenge's Security Level](doc:53658c1d-11f5-4140-a837-f3e5c4104620)
- [Vulnerability Training Modules](doc:4f934061-7bde-4466-ab41-902d180312fc)
- [How to attempt to access another user's data](doc:9e4770fa-424f-4fc1-a7bf-39e72c31ea1c)
