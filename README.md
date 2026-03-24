# PHP_Laravel12_Blade_Flag


## Project Description

PHP_Laravel12_Blade_Flag is a simple Laravel 12 application that demonstrates how to use the Blade Flags package to display country and language flags using Blade components.

The project provides a clean UI where users can view multiple flags and dynamically change flags using a dropdown selection.

This project helps understand Blade components and third-party package integration in Laravel.


## Features

- Display multiple country flags (USA, India, UK, China, Australia)
- Display language flags (English, Hindi, French, Spanish)
- Dynamic flag change using dropdown
- Instant UI update using JavaScript
- Clean dark-mode responsive UI
- Uses reusable Blade components


##  Technologies Used

- Laravel 12
- PHP 8+
- Blade Template Engine
- Blade Flags Package
- HTML, CSS, JavaScript


---



## Installation Steps


---


## STEP 1: Create Laravel 12 Project

### Open terminal / CMD and run:

```
composer create-project laravel/laravel PHP_Laravel12_Blade_Flag "12.*"

```

### Go inside project:

```
cd PHP_Laravel12_Blade_Flag

```

#### Explanation:

Creates a fresh Laravel 12 project and moves into the project folder.




## STEP 2: Database Setup (Optional)

### Update database details:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel12_Blade_Flag
DB_USERNAME=root
DB_PASSWORD=

```

### Create database in MySQL / phpMyAdmin:

```
Database name: laravel12_Blade_Flag

```

### Then Run:

```
php artisan migrate

```


#### Explanation:

Connects Laravel with MySQL and creates default tables.




## STEP 3: Install Blade Flags Package

### Run:

```
composer require outhebox/blade-flags

```

#### Explanation:

Installs the Blade Flags package to use flag components in Blade.





## STEP 4: Publish Config

### Run:

```
php artisan vendor:publish --tag=blade-flags-config

```

### File created:

```
config/blade-flags.php

```

#### Explanation:

Publishes config file to customize flag settings.





## STEP 5: Route Setup

### Open: routes/web.php

```
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

```

#### Explanation:

Defines route to load the main Blade UI.




## STEP 6: Main Blade UI

### Open: resources/views/welcome.blade.php

```
<!DOCTYPE html>
<html>

<head>
    <title>Laravel Blade Flags</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0f172a, #020617);
            color: white;
        }

        /* 🔥 LESS SPACE */
        .container {
            max-width: 1000px;
            margin: auto;
            padding: 15px;
            /* reduced */
            text-align: center;
        }

        h1 {
            font-size: 24px;
            /* smaller */
            color: #38bdf8;
            margin-bottom: 15px;
            /* reduced */
        }

        .card {
            background: rgba(30, 41, 59, 0.7);
            padding: 25px;
            /* reduced */
            border-radius: 12px;
            margin-bottom: 15px;
            /* reduced */
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.6);
        }

        h2 {
            color: #22c55e;
            margin-bottom: 10px;
            /* reduced */
            font-size: 18px;
        }

        .flag-box {
            display: flex;
            justify-content: center;
            gap: 35px;
            /* reduced */
            flex-wrap: wrap;
        }

        .flag-item svg {
            width: 55px;
            /* smaller */
            height: 55px;
        }

        .flag-item p {
            font-size: 12px;
            margin-top: 3px;
        }

        select {
            padding: 6px;
            border-radius: 6px;
            font-size: 18px;
            margin-top: 5px;

            background: #0f172a;
            /* dark bg */
            color: white;
            /* text white */
            border: 1px solid #38bdf8;

            appearance: none;
            /* remove default style */
        }

        .preview {
            margin-top: 10px;
            /* reduced */
        }

        .preview svg {
            width: 90px;
            /* smaller */
            height: 90px;
        }

        .hidden {
            display: none;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>🌍 Laravel Blade Flags</h1>

        <!-- COUNTRY FLAGS -->
        <div class="card">
            <h2>🌍 Country Flags</h2>

            <div class="flag-box">
                <div class="flag-item"><x-flag-country-us />
                    <p>USA</p>
                </div>
                <div class="flag-item"><x-flag-country-in />
                    <p>India</p>
                </div>
                <div class="flag-item"><x-flag-country-gb />
                    <p>UK</p>
                </div>
                <div class="flag-item"><x-flag-country-cn />
                    <p>China</p>
                </div>
                <div class="flag-item"><x-flag-country-au />
                    <p>Australia</p>
                </div>
            </div>
        </div>

        <!-- LANGUAGE FLAGS -->
        <div class="card">
            <h2>🌐 Language Flags</h2>

            <div class="flag-box">
                <div class="flag-item"><x-flag-language-en />
                    <p>English</p>
                </div>
                <div class="flag-item"><x-flag-language-hi />
                    <p>Hindi</p>
                </div>
                <div class="flag-item"><x-flag-language-fr />
                    <p>French</p>
                </div>
                <div class="flag-item"><x-flag-language-es />
                    <p>Spanish</p>
                </div>
            </div>
        </div>

        <!-- DYNAMIC SELECT -->
        <div class="card">
            <h2>🎯 Select Country (Live Flag)</h2>

            <select id="countrySelect">
                <option value="in">India</option>
                <option value="us">USA</option>
                <option value="gb">UK</option>
                <option value="cn">China</option>
                <option value="au">Australia</option>
            </select>

            <!-- Country Name -->
            <p id="countryName" style="margin-top:10px;">India</p>

            <!-- FLAG PREVIEW -->
            <div class="preview">
                <div id="flag-in"><x-flag-country-in /></div>
                <div id="flag-us" class="hidden"><x-flag-country-us /></div>
                <div id="flag-gb" class="hidden"><x-flag-country-gb /></div>
                <div id="flag-cn" class="hidden"><x-flag-country-cn /></div>
                <div id="flag-au" class="hidden"><x-flag-country-au /></div>
            </div>
        </div>

    </div>

    <script>
        const select = document.getElementById('countrySelect');
        const countryName = document.getElementById('countryName');

        select.addEventListener('change', function () {

            let value = this.value;
            let text = this.options[this.selectedIndex].text;

            // update country name
            countryName.innerText = text;

            // hide all flags
            document.querySelectorAll('.preview div').forEach(el => {
                el.classList.add('hidden');
            });

            // show selected flag
            document.getElementById('flag-' + value).classList.remove('hidden');
        });
    </script>

</body>

</html>

```

#### Explanation:

Creates UI to display country flags, language flags, and dynamic dropdown.




## STEP 7: Run the App  

### Start dev server:

```
php artisan serve

```

### Open in browser:

```
http://127.0.0.1:8000

```

#### Explanation:

Starts the Laravel development server.

Opens the project in browser.




## Expected Output:

### Laravel Blade Flags – Dynamic Country & Language Flag UI:


<img src="screenshots/Screenshot 2026-03-24 115220.png" width="900">


### Interactive Flag Selector UI in Laravel 12:


<img src="screenshots/Screenshot 2026-03-24 115238.png" width="900">

<img src="screenshots/Screenshot 2026-03-24 115248.png" width="900">



---

## Project Folder Structure:

```
PHP_Laravel12_Blade_Flag/
│
├── app/
├── config/
│   └── blade-flags.php
│
├── resources/
│   └── views/
│       └── welcome.blade.php
│
├── routes/
│   └── web.php
│
├── vendor/
│   └── outhebox/blade-flags/
│
├── .env
└── artisan

```
