# How to change a Challenge's security level

This guide shows you how to switch a DVWA challenge between **Low**, **Medium**, **High**, and **Impossible** security levels. Changing the level changes how much protection each challenge uses, from completely vulnerable to fully secured.

## Before you begin

- You must be signed in to DVWA.
- You can access the **DVWA Security** page from the main menu after signing in.
- You do not need to be an administrator to change the security level.

## Change the security level

1. Open the **DVWA Security** page from the main menu.
2. Under **Security Level**, look at the message that shows the current level, for example: **Security level is currently: low**.
3. Open the drop-down list and choose one of these options:
   - **Low**
   - **Medium**
   - **High**
   - **Impossible**
4. Select **Submit**.

The page checks a hidden security token that is tied to your current session. If the token matches, DVWA saves your choice.

5. Look for the confirmation message, for example: **Security level set to medium**.

The **DVWA Security** page reloads and the current level indicator updates. The bottom of the page also shows the new **Security Level**.

6. Open or refresh the challenge you want to practise. The challenge now behaves according to the new level. For example, the Authorisation Bypass challenge becomes stricter as you move from **Low** toward **Impossible**.

Figure: Changing the security level

```mermaid
graph LR
A[Open the DVWA Security page] --> B["Choose Low, Medium, High, or Impossible"]
B --> C[Select Submit]
C --> D{"Is the security token valid?"}
D -- Yes --> E[Level is saved and page reloads]
D -- No --> F["Message: CSRF token is incorrect"]
E --> G[Open a challenge to see the new behaviour]
F --> A
```

Figure: Security levels from least to most protective

```mermaid
graph LR
Low --> Medium --> High --> Impossible
```

## Expected result

The selected level stays active while you continue using DVWA. Every challenge you open after that uses the selected level, and the **Security Level** shown at the bottom of the page updates to match your choice.

## Common issues

### You see "CSRF token is incorrect"

This can happen if you used the browser **Back** button and submitted an old copy of the form, or if you stayed on the page for a long time before selecting **Submit**.

Go back to the **DVWA Security** page, choose the level again, and select **Submit**.

### You are suddenly asked to sign in again

Your session may have expired while you were on the page. Sign in again, return to **DVWA Security**, and repeat the steps.

### A challenge shows "access denied" after you choose impossible

Some challenges are more restricted at the **Impossible** level. For example, a non-admin user may be blocked from certain actions in Authorisation Bypass. This is part of the training behavior for that level, not a setup error.

> [!NOTE]
> The security level applies across the whole DVWA session. If you want one challenge to behave differently from the others, change the level again before opening that challenge.

## Related

- [Key Concepts: Security Levels, Modules and Challenges](doc:b97278e5-b760-4de8-824a-83fe4a884b98)
- [Vulnerability Training Modules](doc:4f934061-7bde-4466-ab41-902d180312fc)
- [Authentication Bypass Practice](doc:8532112e-a810-4b4e-9c7f-23268d3400c1)
- [Troubleshooting Common DVWA Setup and Login Issues](doc:13bebaac-817e-44d2-886d-b7dbdaf610c6)
