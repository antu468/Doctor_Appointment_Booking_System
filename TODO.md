# TODO: Redirect Doctors to My Today Appointments Page After Login

- [x] Add missing imports (Auth and Carbon) to DoctorController.php
- [x] Add new route '/doctor/my-today-appointments' in routes/web.php using DoctorController@myTodayAppointments with 'auth' and 'doctor' middleware
- [x] Modify AuthController.php login method to redirect doctors to the new route based on user role
