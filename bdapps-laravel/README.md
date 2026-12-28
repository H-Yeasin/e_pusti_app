# Setup
1. Copy the folders into your Laravel 10 project.
2. At the end of routes/api.php add:  require __DIR__.'/bdapps.php';
3. In .env set:
   BDAPPS_APP_ID=APP_XXXXXX
   BDAPPS_PASSWORD=your_password
   BDAPPS_NOTIFY_SECRET=a_long_random_string
4. Run: php artisan migrate
5. Set the notification URL in bdapps to:
   https://YOUR_DOMAIN/api/bdapps/notify/YOUR_SECRET

# Flutter calls (send header Accept: application/json)
POST /api/otp/request              {"phone":"018XXXXXXXX","consent":true}
POST /api/otp/verify               {"request_id":"...","otp":"123456"}
GET  /api/subscription/status      Authorization: Bearer TOKEN
POST /api/subscription/unsubscribe Authorization: Bearer TOKEN
