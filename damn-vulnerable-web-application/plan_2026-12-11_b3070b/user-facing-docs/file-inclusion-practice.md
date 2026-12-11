# File inclusion practice

File Inclusion Practice is a hands-on security training area in DVWA that lets you practice finding and exploiting file inclusion weaknesses. It is designed for security learners and testers who want to understand how unsafe page selection can expose files or load content from outside sources.

## What file inclusion is

Many web applications use visitor input to choose a file to display. If that input is not carefully checked, you can request a file the application did not intend to show. When the file is already on the training server, the practice is called **local file inclusion (LFI)**. When the file comes from another server, it is **remote file inclusion (RFI)**.

Figure: Local and remote file inclusion

```mermaid
graph TD
A[File Inclusion Practice] --> B[Local file inclusion]
A --> C[Remote file inclusion]
B --> D[Read a file already on the training server]
C --> E[Load content from another server]
```

## Challenge goal

The practice goal is to read all five famous quotes from a hidden flags page by using file inclusion alone. The page also includes a hidden sample page that confirms when you have gone beyond the visible options.

> [!NOTE]
> Remote inclusion depends on your training environment. If the server blocks outside content, the practice page shows a warning and remote exercises may not work. The page also reports the PHP version in use because newer PHP versions can change this behavior.

## What you can do

When you open the practice page, you can choose from three visible sample pages:

- **file1.php** opens the first sample page.
- **file2.php** shows a quote from comedian Nick Helm.
- **file3.php** displays details about your current session and request, including your user name, IP address, browser identifier, and the host that served the page.

A fourth sample page, **file4.php**, is intentionally hidden from the list. Reaching it tells you that you successfully included a file that was not offered as a link.

## Security levels

The practice area uses the security level selected in your training session. Each level changes which page names the application accepts.

Figure: Security levels and what they accept

```mermaid
graph LR
A[Choose a security level] --> B[Low]
A --> C[Medium]
A --> D[High]
A --> E[Impossible]
B --> F[Accepts direct input]
C --> G[Applies limited filtering]
D --> H[Accepts matching file names]
E --> I[Accepts an exact list]
```

### Low

At Low, whatever page name you supply is used directly. You can typically include local files, and remote inclusion is possible if the environment allows it. The practice page shows a notice if the required server settings are not enabled.

### Medium

At Medium, some obvious patterns are filtered, but the protection is incomplete. Local file inclusion is still possible, and remote inclusion may be reachable by using alternate forms that the filter misses.

### High

At High, only page names that begin with **file** are accepted, along with the main practice page. This is stricter, but it still allows files that match that pattern, including files that are not listed as visible options.

### Impossible

At Impossible, the application accepts only a fixed list of known page names. Each allowed page is listed exactly, so page names outside that list are rejected.

## More learning resources

The practice page provides links to external educational material from Wikipedia and OWASP. These resources cover file inclusion testing and remote file inclusion in more depth.

## Related pages

- [Try the local file inclusion walkthrough](doc:e094c8a3-7a65-4299-82cd-e74866b56216)
- [Understand how vulnerability training modules fit together](doc:4f934061-7bde-4466-ab41-902d180312fc)
