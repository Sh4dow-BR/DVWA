# File upload practice

File Upload Practice is a web security training module for security learners, testers, and anyone who wants to understand how attackers exploit unverified file uploads. It lets you practice uploading files to a target application and trying to bypass the upload restrictions enforced at different security levels.

The goal is to upload a file that lets you run a command or function of your choice on the target system, just as an attacker would. Along the way, you can observe how each security level accepts or rejects your file and learn why upload verification matters.

## What you can do

- Choose a file from your computer using the **Choose an image to upload** file picker.
- Start the upload with the **Upload** button.
- See a success or rejection message after each attempt.
- Switch among four security levels to practice against different upload controls.
- View links to outside resources about unrestricted file upload risks.
- Use the practice area to test what happens when an upload destination is not writable or when image-processing support is unavailable.

## How security levels change upload behavior

The chosen security level controls which files pass the upload check. The following diagram shows the high-level checks at each level.

Figure: File upload checks by security level

```mermaid
graph TD
A[Choose an image] --> B[Select Upload]
B --> C[Security level]
C -->|Low| D[Accepts any upload]
C -->|Medium| E[Checks reported file type and size]
C -->|High| F["Checks extension, size, and image content"]
C -->|Impossible| G[Checks everything and re-encodes image]
D --> H[Upload success or rejection message]
E --> H
F --> H
G --> H
```

| Security level | What it accepts | What it checks |
| --- | --- | --- |
| Low | Any file | No content check; it relies only on trust |
| Medium | Files reported as JPEG or PNG | Reported file type and file size under 100,000 bytes |
| High | Files with `.jpg`, `.jpeg`, or `.png` extension that pass an image content check | File extension, size, and image content |
| Impossible | Genuine JPEG or PNG images | Reported file type, extension, size, image content, a valid session token, and image re-encoding |

At **Low**, the module does not verify the file contents in any way. Any valid file can be uploaded.

At **Medium**, the module checks the file type reported by the client. Only files reported as JPEG or PNG, and under 100,000 bytes, are accepted. This restriction can be bypassed by changing the reported file type.

At **High**, the module checks that the file has a `.jpg`, `.jpeg`, or `.png` extension and that the content looks like an image. The file may still bypass the check when combined with another vulnerability such as [File Inclusion Practice](doc:0067dd23-731d-43b9-8888-b12ac03510f2).

At **Impossible**, the module checks everything from the other levels and then re-encodes the image. This strips non-image code and metadata from the file, and the module also gives the uploaded file a new, random name. After a successful upload, a link to the uploaded file appears.

## Success and rejection messages

When a file is accepted, the module displays a confirmation message showing where the file was uploaded. At **Impossible**, the confirmation message includes a clickable link to the uploaded image.

When a file is rejected, the module displays one of these messages:

- **Your image was not uploaded.**
- **Your image was not uploaded. We can only accept JPEG or PNG images.**

## Environment warnings

The module may show warnings about the practice environment:

- A warning appears if the upload destination folder is not writable.
- A warning appears if the image-processing support is not installed.

These warnings help you understand whether the environment is ready for the practice.

> [!NOTE]
> Use this module only on systems you have permission to test. It is intended for your own learning environment.

## Related pages

- [How to upload a PHP web shell](doc:bfd3a048-0a10-40d0-b20e-3acb7b9c1634)
- [File Inclusion Practice](doc:0067dd23-731d-43b9-8888-b12ac03510f2)
- [Vulnerability Training Modules](doc:4f934061-7bde-4466-ab41-902d180312fc)
