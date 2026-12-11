# JavaScript attacks practice

JavaScript Attacks Practice is a browser-based training module for security learners and testers. It teaches you how JavaScript runs in a user's browser and how client-side checks can be analyzed and bypassed. The goal is simple to read but intentionally tricky to complete: submit the word "success" to win.

## Who it's for

This module is for:

- Security learners who want hands-on experience with JavaScript-based protections
- Testers who need to understand client-side trust boundaries
- Anyone preparing for web application security assessments

## What you can do

When you open the JavaScript Attacks page, you see a form with a **Phrase** field and a **Submit** button. The phrase field starts with the value `ChangeMe`. The page prompts you to **Submit the word "success" to win**.

To succeed, you:

1. Analyze the JavaScript protection that is active at the selected difficulty level
2. Change the **Phrase** field to `success`
3. Update a hidden value the page checks against the phrase
4. Select **Submit**

After submitting, you see one of these messages:

- `Well done!` when your phrase and hidden value match
- `Invalid token.` when the phrase is correct but the hidden value is not
- `You got the phrase wrong.` when the phrase is not `success`
- `Missing phrase or token.` when either value is not sent

Figure: JavaScript Attacks challenge flow

```mermaid
graph LR
A[Open JavaScript Attacks page] --> B[Read on-screen prompt]
B --> C[Analyze page JavaScript protection]
C --> D[Change Phrase to success]
D --> E[Update hidden token]
E --> F[Select Submit]
F --> G{"Was token accepted?"}
G -- No --> H[See error message]
G -- Yes --> I["See Well done!"]
H --> C
```

## Difficulty levels

The JavaScript Attacks practice changes its protection based on the security level you select in the training environment. Low, Medium, and High each use a different type of JavaScript challenge. There is no Impossible level.

Figure: JavaScript Attacks difficulty progression

```mermaid
graph LR
A[Low - protection is inline] --> B[Medium - protection is in a separate minimized file]
B --> C[High - protection is obfuscated]
C --> D[Impossible - not available]
```

### Low level

At this level, the JavaScript protection is included directly on the page. You can read the page and work out how the hidden value is generated. The help text suggests changing the phrase to `success` and then calling the page's function that updates the hidden value.

### Medium level

At this level, the JavaScript is moved into its own file and minimized to make quick reading more difficult. You can use your browser's **Pretty Print** feature to make the code more readable. The help text points out that a delayed process is responsible for generating the hidden value.

### High level

At this level, the JavaScript is obfuscated by at least one engine. You need to step through the code and separate useful behavior from filler. The help text notes that two packing tools were used and suggests trying a deobfuscation tool. One approach is to deobfuscate the page's JavaScript, place the readable version in your browser, and then call three functions in the right order with the right parameters.

### Impossible level

There is no impossible level. The page explains that you can never fully trust input that comes from a user, and you cannot stop a user from changing anything sent to their browser. Because any code sent to the user can be manipulated or bypassed, the module ends at High. At the Impossible level, the page displays only the explanation and no submission form.

## Benefits

Practicing JavaScript Attacks helps you:

- Build confidence in reading and understanding browser-based JavaScript
- Learn how to use browser developer tools to inspect and alter client-side behavior
- Understand why trusting client-side controls is risky
- Practice deobfuscating and stepping through complex JavaScript
- Develop a stronger mental model of the boundary between the browser and a server

## Limits

This module focuses on client-side JavaScript analysis. The help text explains that the attacks could also be carried out by analyzing network traffic, but that approach is not the objective and is typically more difficult.

The module intentionally has no impossible level because its own guidance is that any code sent to a user can be manipulated.

## Related

- [Analyze obfuscated JavaScript code](doc:a0cc9190-bc08-42a4-8db0-9d76ec632de1)
- [Vulnerability Training Modules](doc:4f934061-7bde-4466-ab41-902d180312fc)
- [Cross-Site Scripting (XSS) Practice](doc:eb24b125-c5a4-4661-ab4b-04756851c7eb)
