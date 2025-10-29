## Test Plan

| ID        | Description | Expected Result | Priority |
|-----------|-------------|-----------------|----------|
| TC001     | Admin adds a new track with valid data. | The system saves the track to the database and displays it to users. | high |
| TC002     | New user registration with valid data. | The system successfully creates the user account and provides feedback on the successful registration. | high |
| TC003     | Registration with invalid data (email, name, phone number, age). | The system shows an error and does not allow registration. | high |
| TC004     | Registration with a duplicate email address. | The system shows an error that the account already exists. | high |
| TC005     | Successful login with correct credentials. | The system successfully logs the user into their account. | high |
| TC006     | Login with incorrect credentials. | The system shows an error and does not log the user in. | high |
| TC007     | Viewing lap time data. | The lap time details are displayed correctly. | high |
| TC008     | Viewing own profile. | The system correctly displays the user's own data and lap times. | high |
| TC009     | Viewing another user's profile. | The system correctly displays the other user's data and lap times. | high |
| TC010     | User writes a comment on a lap time. | The comment is saved to the database and appears in the lap time details. | medium |
| TC011     | Submitting invalid (empty) comments. | The system shows an error that the comment cannot be empty. | medium |
| TC012     | Normal user tries to add a track. | The system denies the operation due to insufficient permissions. | high |
| TC013     | Admin user accepts lap times. | The system successfully executes the operation. | high |
| TC014     | Simultaneous login of 100 users. | The system handles the load stably and does not crash. | high |
| TC015     | Displaying a large number of tracks, lap times, and comments. | The tracks, lap times, and comments load quickly and do not slow down the interface. | high |



