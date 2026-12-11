# Cryptographic failures practice

Cryptographic Failures Practice is a security training module that helps you learn how weak or incorrectly used encryption can expose secrets. It gives you hands-on scenarios where cryptography is implemented poorly, and you can experiment with encoding mistakes, token forgery, and decryption attacks.

This practice is part of the broader DVWA training environment and follows the standard security level system. When you open the practice, you see a page titled **Vulnerability: Cryptography Problems**, with the level you chose determining which cryptographic flaw you work with.

## Who it's for

This practice is for security learners, penetration testers, and anyone who wants to understand how cryptography fails in real-world applications. You do not need to be a cryptography expert. Each level includes help content that walks you through the concepts and offers step-by-step guidance.

## What you can do

The practice focuses on three core cryptographic weaknesses:

- Using encoding instead of encryption
- Using algorithms with known weaknesses
- Exploiting padding oracles

You can work with each weakness at a different security level, giving you a realistic progression from beginner mistakes to advanced attacks.

### Low level: Encoding instead of encryption

At this level, you interact with a messaging system that claims to be secure but actually uses basic encoding rather than real encryption. You can:

- Enter messages and encode or decode them directly in your browser
- Observe how the same text always maps to the same output
- Use pattern recognition to recover the hidden key
- Decode an intercepted message to find a hidden password
- Enter that password in a login form to prove you have solved the challenge

The encoding uses a repeating key, which means the more text you work with, the easier it is to spot the pattern.

> [!NOTE]
> The key used at this level is the Dutch word for "password," which is a reminder that secrets and systems might not be in English.

### Medium level: Block swapping with AES-128-ECB

At this level, you receive three stolen session tokens belonging to three different users:

- **Sooty**, an administrator whose session has expired
- **Sweep**, a regular user whose session has expired
- **Soo**, a regular user whose session is still valid

Each token is encrypted using AES-128-ECB. Because this mode encrypts data in independent fixed-size blocks, you can break tokens into blocks and rearrange them to create a new token. You can:

- Break each captured token into fixed-size blocks
- Identify blocks that repeat across tokens and map them to fields such as username, expiry time, and privilege level
- Combine blocks from different tokens to forge a token that grants administrator access to the Sweep account
- Submit your forged token in the form to receive the success message

The practice page gives you the known token format and a comment from the documentation that confirms the algorithm in use.

### High level: Padding oracle attack on AES-128-CBC

At this level, you receive an encrypted token from an application that uses AES-128-CBC. This mode is vulnerable to a padding oracle attack. You can:

- Submit modified tokens through the form and observe how the system responds
- Use the response differences to recover the decrypted content one byte at a time
- Forge a new token that identifies you as an administrator
- Receive a welcome message confirming your forged identity

A downloadable helper script is available from the help panel. It runs the full attack with debug output and can target either the practice site or a local simulation.

### Impossible level: AES-256-GCM

At this level, the system uses AES-256-GCM with a unique initial value for every message. This represents current cryptographic best practice. You can:

- View the encrypted token
- Attempt to manipulate it and submit your changes
- Observe that the robust design resists the attacks that worked at lower levels

The help text is clear that "impossible" is never absolute in cryptography. What is secure today might be broken tomorrow, but this level shows what a recommended modern setup looks like.

## How the security levels map to skills

The practice arranges the levels from easy to advanced, with each level introducing a different real-world mistake:

```mermaid
graph LR
    A[Low] --> B[Encoding instead of encryption]
    C[Medium] --> D[Block swapping with AES-128-ECB]
    E[High] --> F[Padding oracle attack on AES-128-CBC]
    G[Impossible] --> H[AES-256-GCM with unique IV]
```

Figure: Security levels map to the cryptographic weakness being practiced

When you select a security level in the main DVWA application and open the cryptography module, the content automatically changes to match that level.

## Solving a challenge end to end

The overall journey through the practice follows the same pattern at every level:

```mermaid
graph TD
    A[Open cryptography module] --> B[Read the challenge brief]
    B --> C[Examine the intercepted data]
    C --> D[Apply the relevant crypto technique]
    D --> E[Submit your result]
    E --> F{Outcome}
    F -->|Success| G[Welcome message confirms success]
    F -->|Failure| H[Error or warning shows in the form]
```

Figure: The flow from reading a challenge to submitting a solution

The practice gives you all the data you need on the page, including intercepted messages or stolen tokens, a relevant input form, and clear feedback when your attempt succeeds or fails.

## Learning outcomes

By working through all the levels, you will learn to:

- Recognize when a system is using encoding rather than encryption
- Understand why encrypting each block independently is dangerous
- See how error responses can leak information needed to decrypt data
- Appreciate why authenticated encryption and unique initial values matter
- Apply these lessons to assess real-world applications

## Built-in help and external resources

Every level includes a help panel with a **Show Answer** button. The help panel explains what the vulnerability is, gives hints that guide you toward the solution, and in many cases reveals a fully worked answer.

The page also includes a **More Information** section with links to external resources covering block cipher modes, padding oracle attacks, XOR encryption, and more. If you want extra depth beyond the practice itself, these resources provide detailed technical explanations.

You can also download helper scripts for the medium and high levels. These scripts let you explore how tokens are generated and manipulated, giving you a deeper understanding of the attack mechanics.

## Related pages

- [Vulnerability Training Modules](doc:4f934061-7bde-4466-ab41-902d180312fc) – Learn about the overall training module capability of DVWA.
- [Key Concepts: Security Levels, Modules and Challenges](doc:b97278e5-b760-4de8-824a-83fe4a884b98) – Understand the security level system used in this practice.
- [How to generate tokens using weak algorithm](doc:45bdc828-3ca9-4f05-8f4d-4f7d51929d23) – A step-by-step guide for working with token generation in this practice.
- [API Access](doc:9ed0a6a1-e075-476f-a2ce-82af77845b32) – Explore how token-based authentication relates to the concepts practiced here.
