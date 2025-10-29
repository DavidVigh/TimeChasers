# Admin Documentation

## Introduction
This documentation is intended for administrators managing the TimeChasers platform. It covers advanced features and administrative tasks.

## Getting Started

### Admin Login:
- Use your admin credentials to log in to the platform.
- Access the admin dashboard for management tools.

## Features

### 1. Manage Users
- View all registered users.
- Edit user details, such as roles or descriptions.
- Delete users if necessary.

### 2. Manage Lap Times
- Approve or reject pending lap times.
- Edit lap time details, including:
  - Circuit information.
  - Environmental conditions (e.g., wind speed, humidity, precipitation).
  - Associated user and car details.

### 3. Manage Circuits
- Add new circuits with details like name, length, and location.
- Edit or delete existing circuits.

### 4. Manage Comments
- View all comments on lap times.
- Delete inappropriate or spam comments.

## Error Handling

- **Failed Lap Time Approval**: Ensure all required fields are filled in before approving a lap time.
- **User Deletion Errors**: Verify the user ID and ensure the user is not associated with critical data before deletion.

## Developer Notes
For developers working on the project, refer to the codebase and testing documentation in the [docs](/docs/) folder. Key files include:
- **Testing Plan**: [Testing_Plan.md](/docs/Testing_Plan.md)
- **API Endpoints**: [Endpoints](/backend/routes/api.php), [Controllers](/backend/app/Http/Controllers/), [Requests](/backend/app/Http/Requests/)
