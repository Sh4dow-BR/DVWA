# CAPTCHA bypass practice

CAPTCHA Bypass Practice is a training challenge for security learners and testers. It presents a password change form protected by a CAPTCHA and asks you to change the current user's password in an automated way, without completing the CAPTCHA correctly. The challenge teaches you to identify and exploit common weaknesses in CAPTCHA-based protections.

## Who it's for

This practice is for anyone who wants to understand how CAPTCHA defenses can fail. Typical users include:

- Security learners who want hands-on experience with authentication and anti-automation flaws
- Penetration testers who need to recognize CAPTCHA bypass techniques
- Developers who want to see what a secure password change flow looks like versus an insecure one

## What you can do

When you open the CAPTCHA Bypass Practice, you see a password change form with these fields:

- **New password**
- **Confirm new password**
- **Current password** (only at the Impossible security level)
- A reCAPTCHA challenge

The goal is to change the password of the account you are signed in with while bypassing the CAPTCHA check. Depending on the security level you choose, you can attempt different bypass strategies.

## Security levels and what they teach

The challenge offers four security levels: **Low**, **Medium**, **High**, and **Impossible**. Each level adds protections and demonstrates a different weakness or strength.

### Low security

At Low security, the password change is split into two parts. First you submit the new password and complete the CAPTCHA. If the CAPTCHA is correct, you see a second confirmation step. The weakness is that you can skip the first step entirely and submit the password change directly to the second step. This bypasses the CAPTCHA without ever solving it.

### Medium security

At Medium security, the app tries to remember whether you already passed the CAPTCHA by storing a marker on your side. Because that marker can be changed by you, you can tell the app that you already passed the CAPTCHA, even if you never did. The password change then proceeds after you adjust that marker.

### High security

At High security, the app has leftover development code that was never removed. If you use a special CAPTCHA value together with a specific browser identifier, the CAPTCHA check is treated as passed. This lets you bypass the CAPTCHA without completing it.

### Impossible security

At Impossible security, the CAPTCHA check and password update happen in a single step. You must also provide your current password correctly. There is no bypass available at this level; it represents a secure implementation.

Figure: Bypass paths by security level

```mermaid
graph LR
    Low[Low security] --> LowBypass[Skip directly to confirmation]
    Medium[Medium security] --> MedBypass[Mark CAPTCHA as passed]
    High[High security] --> HighBypass[Use developer override values]
    Impossible[Impossible security] --> NoBypass[No bypass available]
```

Figure: Normal password change flow at Low and Medium security

```mermaid
graph LR
    Start[Enter new password] --> Verify[Complete CAPTCHA]
    Verify --> Step1[Step 1 accepted]
    Step1 --> Confirm[Confirmation step]
    Confirm --> Done[Password updated]
    Start --> Bypass[Skip CAPTCHA]
    Bypass --> Confirm
```

## Benefits

Working through this challenge helps you:

- Recognize why multi‑step processes can be bypassed when each step is not fully protected
- Understand that trusting information from the user's browser is unsafe
- Learn how leftover development code can create serious security holes
- See what a secure password change flow looks like at the Impossible level

## Key limits and requirements

- You can only change the password of the account you are currently signed in with. The practice does not affect other accounts or the wider system.
- The challenge uses a third‑party CAPTCHA service (reCAPTCHA). If the training environment is missing its reCAPTCHA key, the password change form is hidden and you see a message asking the site administrator to set up a key.
- At the Impossible level, there is no bypass. The challenge is intentionally scored as secure.

## Related

- See [How to attempt to bypass CAPTCHA using automation](doc:04cb0bb4-f4a1-499d-b923-d3153e0fff47) for a step-by-step walkthrough.
- Explore the full set of modules in [Vulnerability Training Modules](doc:4f934061-7bde-4466-ab41-902d180312fc).
- If you are also interested in authentication weaknesses, see [Authentication Bypass Practice](doc:8532112e-a810-4b4e-9c7f-23268d3400c1).
