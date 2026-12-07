# milestone-5

# Name: Luke McDevitt

# Date: 2026-11-25

# Time: 120000

Advanced Features and Testing

Tasks:

§Implement search functionality.

Set up unit tests for the application services.

# Inside tests folder

Set up an _Inventory Test_, called InventoryTest.php, which uses the Laptop model inside of the main App file to make sure that the laptop inventory index loads correctly.
If it does, the response I set up is a $this->get('/laptops'); response so to take the user to the ('/laptops'); file, and pulls out a (200) HTTP response.

# Inside the tests folder inside the Unit folder:

set up a _LaptopTest_, which includes the inventory.
set up a _RentalTest_, which includes the start date, and the end date of the rentals.

# Inside the tests folder inside the Feature folder:

Set up a _Search.php_ file so that way customers can easily search the website.
Set up a Dashboard test file so that way i could test the usability of the dashboard.

# Inside the feature folder there is an Auth folder that includes:

1. VerificationNotificationTest.php
2. TwoFactorChallengeTest.php
3. RegistrationTest.php
4. PasswordResetTest.php
5. PasswordConfirmationTest.php
6. EmailVerificationTest.php
7. AuthenticationTest.php
   each one of these are for the Authentication and Authorization portion of the App.
