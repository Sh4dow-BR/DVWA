# Content security policy bypass practice

Content Security Policy (CSP) is a browser defense that tells the browser which scripts and resources a page is allowed to load or run. This practice module deliberately uses weak or misconfigured CSP rules so you can learn how attackers defeat them. You will attempt to make JavaScript run in a page that tries to block it.

## Who it's for

This practice is for security learners and testers who want to understand CSP, how it fails, and how to spot weak configurations. You should already be comfortable with basic web concepts and ideally have some experience with browser developer tools. The exercises are intentionally vulnerable and belong in an isolated training lab.

> [!NOTE]
> Use this module only in an isolated training environment. The techniques you practice here are unsafe to use on systems you do not own or have permission to test.

You need to be signed in to DVWA to access this practice page.

## What you can do

The module presents four levels of CSP bypass difficulty: low, medium, high, and impossible. You choose a level using the standard security level selector, then complete the challenge for that level. Each level focuses on a different common mistake:

- **Low**: The policy allows scripts from several external sites. You include a script from a host that is allowed by the policy, ideally one that serves a JavaScript file you control.
- **Medium**: The policy allows inline scripts only when they include a particular nonce. The nonce is visible in the page. You inject your own inline script that reuses the nonce.
- **High**: The page loads a piece of JavaScript from its own server using a JSONP-style request. You modify the callback name used by that request so the server returns your code instead of the expected result.
- **Impossible**: The same JSONP pattern is present, but the callback is fixed and the policy allows only scripts from the same server. No bypass is expected at this level.

The challenge at every level is the same: get JavaScript to run in the page despite the configured CSP.

Figure: CSP practice level focus
```mermaid
graph TD
    A[Low] --> B[Include script from an allowed external host]
    C[Medium] --> D[Use the visible nonce to inject inline script]
    E[High] --> F[Change the JSONP callback to execute your code]
    G[Impossible] --> H[Callback fixed and local-only scripts]
```

At the low level, the practice page includes a text field where you enter a URL, and the page adds that URL as a script source. The help text explains which allowed services can host raw JavaScript and which block execution. The page also shows example URLs that work and URLs that fail because of the server's response headers.

At the medium level, the page places whatever you enter directly into the page content. The policy declares a nonce, and that exact nonce value is shown in the visible page source. Your goal is to create an inline script that uses the nonce so the browser allows it.

At the high level, the page displays a sum puzzle and a **Solve the sum** button. The button loads a script from the same server using a JSONP-style URL. The URL accepts a `callback` parameter. You can change that parameter so the returned script calls the function you want, letting you run your own JavaScript.

At the impossible level, the page also shows the sum puzzle and **Solve the sum** button, but the callback is fixed and the policy restricts scripts to the same server. The exercise is intended to show a configuration that is secure against the bypasses demonstrated in the lower levels.

## Benefits

Working through the CSP practice helps you:

- Understand how CSP policies are written and what each part means.
- Learn to examine a policy and spot allowed sources that can be abused.
- Practice common bypass techniques, including external script inclusion, nonce reuse, and JSONP callback manipulation.
- Compare vulnerable configurations with a secure configuration.
- Build the analytical skills needed to find CSP problems in real applications.

## Key options and limits

The main option you control is the security level. You can switch between low, medium, high, and impossible at any time from the security settings page. The module also provides a help button on the practice page that explains each level and shows spoilers for hints. A **View Source** button lets you see how the page is built, which is part of the learning experience.

The impossible level is designed to resist the attacks used in the lower levels. It does not present a known bypass in the provided exercises. The module's help text states that none of the vulnerabilities are actual flaws in CSP itself; they are flaws in how CSP has been implemented by developers.

The module was developed by Digininja, and the practice page links to external references for more reading on Content Security Policy.

## Related

- [Getting Started with DVWA](doc:8db6fde1-36d3-4c77-944f-ed94171e76f6)
- [Key Concepts: Security Levels, Modules and Challenges](doc:b97278e5-b760-4de8-824a-83fe4a884b98)
- [How to Change a Challenge's Security Level](doc:53658c1d-11f5-4140-a837-f3e5c4104620)
- [Vulnerability Training Modules](doc:4f934061-7bde-4466-ab41-902d180312fc)
- [How to attempt to bypass CSP with inline script](doc:d81cc837-4c0a-4977-b978-b059dcd9acc7)
- [Cross-Site Scripting (XSS) Practice](doc:eb24b125-c5a4-4661-ab4b-04756851c7eb)
