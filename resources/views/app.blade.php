<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Karim Maskrot - Développeur Laravel junior</title>
    <link rel="icon" type="image/svg+xml" href="{{Vite::asset('resources/assets/km.svg')}}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://www.google.com/recaptcha/api.js?render={{ config('recaptcha.public') }}"></script>
    <!--suppress JSUnresolvedVariable -->
    <script>
        grecaptcha.ready(() => {
            grecaptcha.execute('{{ config('recaptcha.public') }}', {action: 'message'}).then(token => {
                document.querySelector('#recaptcha_token').value = token;
            });
        });
    </script>
</head>
<body>
<div style="background-color: #031a44;
background-image: url('{{Vite::asset('resources/assets/background.svg')}}');
"
     class="h-dvh fade-in w-dvw overflow-hidden bg-cover bg-no-repeat">
    @include('components.menu')

    @include('components.timer')

    <div class="links z-40 absolute gap-x-4  flex  bottom-5 right-5 lg:bottom-10 lg:right-10">
        <a class="w-fit h-fit rounded-full bg-white  p-3 " target="_blank" href="https://www.linkedin.com/in/karim-maskrot-3a49ab216">
            <img class="size-6" src="{{Vite::asset('resources/assets/linkedin.png')}}" alt="">
        </a>
        <a class="w-fit h-fit rounded-full bg-white p-3" target="_blank" href="https://gitlab.com/karimmaskrot">
            <img class="size-6" src="{{Vite::asset('resources/assets/gitlab.png')}}" alt="">
        </a>
    </div>

    <div class="links z-40 absolute gap-x-4  flex left-5 bottom-5  lg:bottom-10 lg:left-10">
        <a class="w-fit h-fit rounded-xl bg-white  p-3 " download="Maskrot Karim - CV.pdf" href="{{asset('storage/cv.pdf')}}">
            <img class="size-6 bg-white text-white" src="{{Vite::asset('resources/assets/download.svg')}}" alt="">
        </a>
    </div>

    <div class="absolute left-0  right-0 lg:top-5 z-10 mx-auto w-fit">
        <img class=" size-20 md:size-30 lg:size-40" src="{{Vite::asset('resources/assets/km.svg')}}" alt="">
    </div>


    @include('pages.first')
    @include('pages.presentation')
    @include('pages.experience')
    @include('pages.projects')
    @include('pages.contact')
</div>

</body>

</html>
