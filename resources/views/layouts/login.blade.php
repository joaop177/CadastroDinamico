<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        

        <title>teste </title>

        
    </head>


    <body class = "bg-login">
        <div class  = "card-login">
            <div class ="logo-wrapper-login">
                <a href="{{ route('login')}}"> <img src="{{asset('images.dd')}}" alt="logo" class="logo-login"></a>
            </div>
            @yield('content')
        </div>

            
           
        


        
    </body>
</html>
