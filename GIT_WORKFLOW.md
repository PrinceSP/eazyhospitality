___
name: generating commit messages
description: MANDATORY skill for ALL commits. Must be used EVERY TIME before creating any GIT commit. NO EXCEPTIONS.
___

# Generating Commit

## CRITICAL REQUIREMENT 

**THIS SKILL MUST BE USED FOR EVERY SINGLE COMMITS**


## Mandatory Process 

**BEFORE ANY `git commit` COMMAND:**
1. **ALWAYS USE** `git status` to CHECK THE CURRENT STATUS OF YOUR REPOSITORY
2. **ALWAYS USE** `git diff --cached` to CHECK THE CHANGES YOU ARE ABOUT TO COMMIT
3. **ALWAYS USE** `git log --oneline --graph --decorate` to REVIEW THE COMMIT HISTORY
4. **ALWAYS USE** analyze the staged changes and generate a commit message that accurately describes the changes
5. **ALWAYS USE** generate a commit message following the format below
6. **NEVER** commit without following this process

## Required Commit Message Format

1. **Summary line** (under 50 characters)
   - Use present tense imperative mood
   - Be specific and descriptive
   - Start with a verb in the imperative mood (e.g., "Add" not "Added" or "Adding")
   - Capitalize the first letter
   - Do not end with a period
   - Example: "Add user authentication"

2. **Blank line** (empty line after summary line)

3. **Body** (optional)
   - Explain what changed and why
   - Describe the problem solved
   - Mention any trade-offs or important details
   - Use present tense
   - Separate paragraphs with blank lines

4. **Detailed description**
   - Explain WHAT was changed
   - Explain WHY it was changed
   - List affected components/files
   - Include any important context



## Best Practices

- Use clear, descriptive commit messages
- Use present tense ("Add feature" not "Added feature")
- Include the "why" not just the "what"
- Start summary with action verb (Add, Update, Fix, Remove, etc.)
- Be specific about what components/files are affected

## Example Good Commit

```
Fix: Update user authentication to support two-factor authentication

- Added two-factor authentication to user login process
- Implemented fallback to password-only login if 2FA is not configured
- Updated authentication service to handle 2FA token verification
- Added unit tests for 2FA functionality
- Modified database schema to support 2FA configuration
```

```
feat: add user profile management module

This commit introduces a new user profile module that allows users to update their profile information.

Changes:
- Created `UserController` for profile management operations
- Added `UserProfile` model and database migration
- Implemented profile update API endpoint
- Updated user authentication flow to support profile updates
```

```
docs: update API documentation for user management endpoints

Updated the API documentation to include details about the user management endpoints.

Changes:
- Updated `README.md` with new API documentation
- Added endpoint descriptions and usage examples
- Included request/response examples for all endpoints
```

```
refactor: refactor user authentication module

Refactored the user authentication module to improve code quality and maintainability.

Changes:
- Extracted authentication logic into separate service classes
- Added proper error handling and validation
- Updated documentation to reflect new architecture
```

```
test: add unit tests for user authentication module

Added unit tests for the user authentication module to ensure code quality and reliability.

Changes:
- Added unit tests for user login functionality
- Included tests for password reset flow
- Added validation tests for authentication endpoints
```


## Example Bad Commit

```
Update files
```

## Reminder

**If you find yourself about to run `git commit` without having followed this skill, STOP immediately and use this skill first.**

## Version History
- v1.1.0 (2025-11-18): Enhanced with mandatory usage requirements and better formatting
- v1.0.0 (2025-11-14): Initial release