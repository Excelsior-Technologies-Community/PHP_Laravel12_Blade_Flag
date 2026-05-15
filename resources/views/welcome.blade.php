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

        .container {
            max-width: 1000px;
            margin: auto;
            padding: 15px;
            text-align: center;
        }

        h1 {
            font-size: 24px;
            color: #38bdf8;
            margin-bottom: 15px;
        }

        .card {
            background: rgba(30, 41, 59, 0.7);
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.6);
        }

        h2 {
            color: #22c55e;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .flag-box {
            display: flex;
            justify-content: center;
            gap: 35px;
            flex-wrap: wrap;
        }

        .flag-item {
            background: #1e293b;
            padding: 15px;
            border-radius: 10px;
            position: relative;
            transition: .3s;
        }

        .flag-item:hover {
            transform: translateY(-6px);
        }

        .flag-item svg,
        .flag-item img {
            width: 55px;
            height: 55px;
        }

        .flag-item img {
            border-radius: 50%;
            object-fit: cover;
        }

        .flag-item p {
            font-size: 12px;
            margin-top: 5px;
        }

        .favorite {
            position: absolute;
            right: 8px;
            top: 5px;
            cursor: pointer;
            font-size: 22px;
        }

        .active {
            color: gold;
        }

        select {
            padding: 6px;
            border-radius: 6px;
            font-size: 18px;
            margin-top: 5px;
            background: #0f172a;
            color: white;
            border: 1px solid #38bdf8;
            appearance: none;
        }

        .preview {
            margin-top: 10px;
        }

        .preview img {
            width: 90px;
            height: 90px;
            border-radius: 10px;
            object-fit: cover;
        }

        .preview svg {
            width: 90px;
            height: 90px;
        }

        .hidden {
            display: none;
        }

        #searchCountry {
            padding: 10px;
            width: 250px;
            border: none;
            border-radius: 8px;
            margin-bottom: 20px;
            outline: none;
            background: white;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>🌍 Laravel Blade Flags</h1>

        <!-- COUNTRY FLAGS -->
        <div class="card">

            <h2>🌍 Country Flags</h2>

            <input
                type="text"
                id="searchCountry"
                placeholder="🔍 Search Country...">

            <div class="flag-box">

                @forelse($countries as $country)

                <div
                    class="flag-item"
                    data-name="{{ $country->country_name }}">

                    <span class="favorite">☆</span>

                    <img
                        src="{{ asset('flags/'.$country->flag) }}"
                        alt="{{ $country->country_name }}">

                    <p>{{ $country->country_name }}</p>

                </div>

                @empty

                <p>No countries found</p>

                @endforelse

            </div>

        </div>



        <!-- LANGUAGE FLAGS -->

        <div class="card">

            <h2>🌐 Language Flags</h2>

            <div class="flag-box">

                <div class="flag-item">

                    <x-flag-language-en />

                    <p>English</p>

                </div>

                <div class="flag-item">

                    <x-flag-language-hi />

                    <p>Hindi</p>

                </div>

                <div class="flag-item">

                    <x-flag-language-fr />

                    <p>French</p>

                </div>

                <div class="flag-item">

                    <x-flag-language-es />

                    <p>Spanish</p>

                </div>

            </div>

        </div>



        <!-- DYNAMIC SELECT -->

        <div class="card">

            <h2>🎯 Select Country (Live Flag)</h2>

            <select id="countrySelect">

                @foreach($countries as $country)

                <option value="{{ $country->flag }}">
                    {{ $country->country_name }}
                </option>

                @endforeach

            </select>

            <p id="countryName" style="margin-top:10px;">

                {{ $countries->first()->country_name ?? 'No Country' }}

            </p>


            <div class="preview">

                @foreach($countries as $country)

                <div
                    id="flag-{{$country->flag}}"
                    class="{{$loop->first ? '' : 'hidden'}}">

                    <img
                        src="{{ asset('flags/'.$country->flag) }}"
                        alt="">

                </div>

                @endforeach

            </div>

        </div>

    </div>



<script>

const select=document.getElementById('countrySelect');

const countryName=document.getElementById('countryName');

if(select){

select.addEventListener('change',function(){

let value=this.value;

let text=this.options[this.selectedIndex].text;

countryName.innerText=text;

document.querySelectorAll('.preview div')
.forEach(el=>{

el.classList.add('hidden');

});

document.getElementById(
'flag-'+value
)
.classList.remove('hidden');

});

}




const search=
document.getElementById(
'searchCountry'
);

search.addEventListener(
'keyup',
()=>{

let value=
search.value.toLowerCase();

document
.querySelectorAll('.flag-item[data-name]')
.forEach(item=>{

let country=
item.dataset.name
.toLowerCase();

item.style.display=
country.includes(value)
?'block'
:'none';

});

});




document
.querySelectorAll('.favorite')
.forEach((star,index)=>{

let favorites=
JSON.parse(
localStorage.getItem(
'favorites'
)
)||[];


if(
favorites.includes(index)
){

star.innerHTML='★';

star.classList.add(
'active'
);

}


star.onclick=function(){

this.classList.toggle(
'active'
);

if(
this.classList.contains(
'active'
)
){

this.innerHTML='★';

favorites.push(index);

}else{

this.innerHTML='☆';

favorites=
favorites.filter(
x=>x!=index
);

}

localStorage.setItem(
'favorites',
JSON.stringify(
favorites
)

);

}

});

</script>

</body>
</html>