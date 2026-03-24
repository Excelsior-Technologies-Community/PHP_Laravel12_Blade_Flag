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