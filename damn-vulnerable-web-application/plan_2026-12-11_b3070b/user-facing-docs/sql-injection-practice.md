# SQL injection practice

SQL Injection Practice is a hands-on training module in DVWA where you can safely test SQL injection attacks against a sample database. It's designed for security learners and testers who want to understand how SQL injection vulnerabilities work, what an attacker can do with them, and how different levels of protection change the outcome.

You must be logged in to DVWA to open this module. If you're new to DVWA, see [How to login to DVWA](doc:f237903c-d751-4b17-a7c2-a97d6fa009d0).

## What you can do

SQL Injection Practice lets you submit a user ID and see the matching first name and surname from the practice database. The main goal is not just to look up a user, but to enter crafted SQL input that causes the application to return data it shouldn't.

The built-in help describes the challenge goal as:

> There are 5 users in the database, with IDs from 1 to 5. Your mission... to steal their passwords via SQLi.

The sample database contains five users with IDs 1 through 5, so the normal range you can query is small and predictable. The practice environment is intentionally vulnerable, so you can experiment without affecting real systems.

## Security levels

The behavior of SQL Injection Practice changes depending on the security level you select in DVWA. There are four levels: **Low**, **Medium**, **High**, and **Impossible**.

| Level | What you see | What happens |
| --- | --- | --- |
| **Low** | A text box labeled **User ID** and a **Submit** button | You can type any text. The application uses your input directly in its query. |
| **Medium** | A dropdown list with IDs 1 through 5 and a **Submit** button | You select from a fixed list, but the submitted value can still be altered before it reaches the query. |
| **High** | A link that says **here to change your ID** | You click the link, enter a value in a separate popup, and that value is stored for the main page to use. |
| **Impossible** | A numeric **User ID** text box, a **Submit** button, and an extra hidden token field | Only a valid number is accepted. The query is predefined and no longer vulnerable. |

Figure: SQL injection practice flow by security level

```mermaid
graph LR
    A[Open SQL Injection page] --> B{Selected security level}
    B -->|Low| C[Type an ID or SQL input]
    B -->|Medium| D[Pick an ID from dropdown]
    B -->|High| E[Click here to change your ID]
    B -->|Impossible| F[Type a numeric ID]
    C --> G[Submit]
    D --> G
    E --> H[Enter ID in popup and submit]
    H --> I[Return to SQL Injection page]
    F --> G
    G --> J[View matching names or error]
    I --> J
```

### Low level

At **Low**, you see a simple text box. You can enter a normal number such as `1`, or you can enter SQL injection input. The application trusts whatever you type, so the lowest level gives you the clearest opportunity to see how SQL injection works.

### Medium level

At **Medium**, the text box is replaced with a dropdown list. The list shows the valid IDs 1 through 5. A simple dropdown might feel safe, but the level still has a known weakness: the submitted value is not fully protected because of how the query is built. The built-in help notes that the protection used at this level does not fully stop query alteration.

### High level

At **High**, you don't type directly into the main page. Instead, you click **here to change your ID**, which opens a separate input page. The value you submit there is stored in your session and then used by the main SQL Injection page. This adds a step, but the core vulnerability is similar to **Low**. The built-in help describes this level as very similar to **Low**, with the input value transferred through a different page.

### Impossible level

At **Impossible**, the module uses a safe query pattern and checks that the supplied value is actually a number. It also checks an additional hidden token. At this level, SQL injection should no longer work, and the module becomes a demonstration of proper protection.

## Results you will see

When you submit a value, the page displays the **ID**, **First name**, and **Surname** for any matching records. At lower levels, a successful injection may return multiple records. At higher levels, the result is limited to at most one record. If something goes wrong with the query, you may see an error message instead of user data.

## Built-in help and references

The SQL Injection page includes a **Help** button that opens a short guide. The guide explains what SQL injection is, describes the challenge goal, and gives level-specific tips including spoiler hints. It also references external SQL injection learning resources.

The **More Information** section on the page links to:

- Wikipedia's SQL injection article
- A SQL injection cheat sheet
- OWASP's SQL injection attack page
- Bobby Tables, a site about SQL injection and how to prevent it

These resources are useful if you want to learn more after completing the practice exercises.


If you want a step-by-step walkthrough for trying a classic SQL injection attack, see [How to attempt classic SQL injection to extract data](doc:e3165197-c7e0-44d7-b32a-890b9eb598a9).

To change the security level and practice the different input methods described above, see [Session & Configuration](doc:b2651528-54cb-466b-a0d1-8f6a503c3f35).

For an overview of other training modules available in DVWA, see [Vulnerability Training Modules](doc:4f934061-7bde-4466-ab41-902d180312fc).
