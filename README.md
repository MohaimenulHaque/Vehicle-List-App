# Vehicles List App

## Here's what was implemented:

## Database Tables (MySQL):
- users - with name, email, phone, address
- vehicles - with make, model, year, price, description, mileage, fuel_type, transmission, color, status
- vehicle_images - multiple images per vehicle
- favorites - user favorites (many-to-many)
- messages - between users about vehicles


## Features:
1. User Authentication - Registration/Login with basic info (name, email, phone, address)
2. Vehicle Listings - Create, edit, delete, view vehicles with multiple images
3. Browse Vehicles - All active vehicles visible to public
4. Favorites - Any user can favorite vehicles (requires login)
5. Messages - Any user can message vehicle sellers (requires login)


## Key Files:
- Models: app/Models/{User,Vehicle,VehicleImage,Message}.php
- Controllers: app/Http/Controllers/{VehicleController,FavoriteController,MessageController}.php
- Views: resources/views/{vehicles,favorites,messages,auth}/
- Routes: routes/web.php