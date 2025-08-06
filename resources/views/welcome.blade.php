<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Mollie6810</title>
    <style>
        .responsive-img {
            max-width: 100%;
            height: auto;
        }

        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f0f0f0;
        }

           /* CSS */
       .button-26 {
           appearance: button;
           background-color: #1652F0;
           border: 1px solid #1652F0;
           border-radius: 4px;
           box-sizing: border-box;
           color: #FFFFFF;
           cursor: pointer;
           font-family: Graphik,-apple-system,system-ui,"Segoe UI",Roboto,Oxygen,Ubuntu,Cantarell,"Fira Sans","Droid Sans","Helvetica Neue",sans-serif;
           font-size: 14px;
           line-height: 1.15;
           overflow: visible;
           padding: 12px 16px;
           position: fixed;
           right: 20px;
           top: 20px;
           text-align: center;
           text-transform: none;
           transition: all 80ms ease-in-out;
           user-select: none;
           -webkit-user-select: none;
           touch-action: manipulation;
           width: fit-content;
       }

        .button-26:disabled {
            opacity: .5;
        }

        .button-26:focus {
            outline: 0;
        }

        .button-26:hover {
            background-color: #0A46E4;
            border-color: #0A46E4;
        }

        .button-26:active {
            background-color: #0039D7;
            border-color: #0039D7;
        }


           /* CSS */
       .button-44 {
           background: #00BF63;
           border-radius: 4px;
           box-sizing: border-box;
           color: #FFFFFF;
           cursor: pointer;
           font-family: Graphik,-apple-system,system-ui,"Segoe UI",Roboto,Oxygen,Ubuntu,Cantarell,"Fira Sans","Droid Sans","Helvetica Neue",sans-serif;
           font-size: 14px;
           line-height: 1.15;
           overflow: visible;
           padding: 12px 16px;
           position: fixed;
           right: 20px;
           top: 20px;
           text-align: center;
           text-transform: none;
           transition: all 80ms ease-in-out;
           user-select: none;
           -webkit-user-select: none;
           touch-action: manipulation;
           width: fit-content;
       }

        .button-44:active,
        .button-44:focus {
            border-bottom-style: none;
            border-color: #dadada;
            box-shadow: rgba(0, 0, 0, .3) 0 3px 3px inset;
            outline: 0;
        }

        .button-44:hover {
            border-bottom-style: none;
            border-color: #dadada;
        }
    </style>
</head>

<body>
    @if(auth('web')->check())
        <a class="button-26" role="button" href="{{route('admin.dashboard')}}">Dashboard</a>
    @else
        <a class="button-44" role="button" href="{{route('login')}}">Login</a>
    @endif

    <img src="{{ asset('images/MockUP.png') }}" alt="Mockup" class="responsive-img">
</body>

</html>
