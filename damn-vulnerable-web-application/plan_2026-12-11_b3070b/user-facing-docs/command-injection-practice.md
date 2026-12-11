# Command injection practice

Command Injection Practice is a hands-on training module within DVWA. It gives you a small web form that pings a device. The form is intentionally vulnerable, so you can practice injecting operating system commands and see the result in a controlled environment.

## Who it's for

This feature is for security learners, penetration testers, and application security students who want a safe, browser-based way to understand remote command execution, also known as RCE.

## What you can do

- Type an IP address into the **Enter an IP address** field and select **Submit**.
- Watch the ping output appear below the form.
- Add extra input to combine the ping with another system command.
- Change the security level to practice against different defenses.
- Use the built-in help for hints and explanations for each level.

## Objective

The built-in objective is to remotely find the user of the web service on the operating system, along with the machine's hostname, by using remote command execution.

## How the flow works

Figure: Command injection practice flow

```mermaid
graph LR
    A[Enter an IP address] --> B[Select Submit]
    B --> C[System processes input according to security level]
    C --> D[Ping or injected command output appears]
    D --> E[Adjust input and try again]
```

## Security levels

The training module offers four levels. Each level applies different input handling before running a ping command.

Figure: Security level progression

```mermaid
graph LR
    L["Low: accepts any input"] --> M["Medium: filters && and ;"]
    M --> H["High: filters more symbols"]
    H --> I["Impossible: only valid IPs"]
```

### Medium

The medium level filters out `&&` and `;`. Other operating system command syntax can still escape the intended command, such as backgrounding the ping command.

### High

The high level filters out a wider set of symbols, including `||`, `&`, `;`, `| `, `-`, `$`, `(`, `)`, and backticks. The filter still contains a small mistake that leaves a bypass available.

### Impossible

The impossible level allows only a strict IP address: four numeric octets separated by periods.

Figure: Impossible level input validation

```mermaid
graph LR
    A[User submits input] --> B{"Is the input a valid IP address?"}
    B -->|Yes| C[Run ping and show output]
    B -->|No| D[Show invalid IP error]
```

If the input does not match the required format, the page shows `ERROR: You have entered an invalid IP.` This level also requires a valid session token.

## What you gain

- Hands-on experience with remote command execution risk.
- Understanding of how weak input validation can lead to system command execution.
- Insight into filtering approaches, from simple blacklists to strict allowlists.
- Practice adapting command syntax for Windows and Linux targets.

## Key options

- Four security levels: **Low**, **Medium**, **High**, and **Impossible**
- A single input field for an IP address and a **Submit** button
- Built-in help with spoilers and operating system references
- Ping command output displayed directly on the page

The ping command runs with the same privileges and environment as the web service user. Command syntax and command names differ between operating systems, so successful input may vary depending on whether the service runs on Windows or Linux.

> [!NOTE]
> Commands entered through this form run with the same privileges and environment as the web service user. Use this exercise only in the isolated DVWA environment.

## Related

- [Execute an OS command through a vulnerable input field](doc:49dc00d1-1d09-4f19-bef8-c3b87495e561)
- [Vulnerability Training Modules](doc:4f934061-7bde-4466-ab41-902d180312fc)
- [SQL Injection Practice](doc:cac200f0-0d08-442c-bab4-451645116ff8)
- [File Inclusion Practice](doc:0067dd23-731d-43b9-8888-b12ac03510f2)
