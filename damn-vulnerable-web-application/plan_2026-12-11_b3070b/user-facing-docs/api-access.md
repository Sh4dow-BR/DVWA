# API access

API Access is a built-in part of DVWA that lets you work with the training data and services through an HTTP API instead of clicking through the on-screen pages. You can read and change information, run health checks, and practice authentication flows from an API client or automated testing tool.

## Who it's for

This feature is for:

- **API clients and automated testers** who want to script interactions with DVWA.
- **Security learners** practicing API-specific weaknesses such as versioning, mass assignment, command injection, and token handling.
- **Integrators and agents** exploring how a programmatic interface fits into a wider testing workflow.

## What you can do

The API groups its operations into four areas.

### Users

You can list all users, view a single user, create a user, update a user's name or level, and delete a user. These user operations are available without an access token.

### Orders

You can list all orders, view a single order, create an order, update an order, and delete an order. Order operations require a valid bearer access token.

### Health checks

You can run four health operations:

- **Ping** returns a simple confirmation.
- **Status** reports the system's health.
- **Echo** sends back the words you provide.
- **Connectivity** checks a target host on your behalf.

### Login and tokens

You can log in, receive an access token and refresh token, and check whether a token is valid.

Figure: API Access capability groups

```mermaid
graph LR
    A[API Access] --> B[Users]
    A --> C[Orders]
    A --> D[Health checks]
    A --> E[Login and tokens]
    B --> B1[List or view a user]
    B --> B2["Create, update, delete"]
    C --> C1[List or view an order]
    C --> C2["Create, update, delete"]
    D --> D1[Ping and status]
    D --> D2[Echo and connectivity]
    E --> E1[Log in]
    E --> E2[Check a token]
```

## How authentication works

When you log in with valid credentials, the API returns three pieces of information:

- An **access token** you use to call protected operations.
- A **refresh token** you use to get a new token pair when the access token expires.
- An **expires in** value that tells you how long the access token remains valid.

The access token remains valid for 3 minutes. The refresh token remains valid for 4 minutes. When both expire, you must log in again.

Figure: Access and refresh token lifecycle

```mermaid
stateDiagram-v2
    [*] --> Logged_out
    Logged_out --> Token_issued: Log in
    Token_issued --> Use_access_token: Call an API operation
    Use_access_token --> Use_access_token: Access token valid
    Use_access_token --> Refresh: Access token expires
    Refresh --> New_token_pair: Refresh token valid
    New_token_pair --> Use_access_token: Continue
    Refresh --> Logged_out: Refresh token expires
    Logged_out --> Token_issued: Log in again
```

## Practice levels

The API Access area offers four difficulty levels, each with a different learning goal.

- **Low** asks you to find an older API version that exposes password hashes.
- **Medium** asks you to update your user name and test whether an extra level parameter can elevate your user to admin.
- **High** focuses on the health operations and asks you to find the vulnerable connectivity check.
- **Impossible** asks you to automate the OAuth 2.0-style login flow in your testing tool of choice.

## Key options

- You can import the published OpenAPI document into a tool such as Swagger UI, Burp, ZAP, or Postman to explore the available operations and set up requests quickly.
- The API returns data in JSON format.
- The sample data includes three users and three orders you can use for practice.
- The order system uses OAuth 2.0-style authentication, so you can practice automated token handling and refresh flows.

## Next steps

- [How to authenticate with API token](doc:d81fd348-d98e-49aa-9301-0c0802ef03d6)
- [Vulnerability Training Modules](doc:4f934061-7bde-4466-ab41-902d180312fc)
- [Broken Access Control Practice](doc:1d049308-9cb2-4099-aa2c-f580e20369da)
