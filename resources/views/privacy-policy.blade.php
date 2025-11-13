<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Karim Maskrot - Développeur Laravel junior - politique de confidentialité</title>
    <link rel="icon" type="image/svg+xml" href="{{Vite::asset('resources/assets/km.svg')}}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@include('components.timer')
<div class="links z-40 absolute gap-x-4  flex  bottom-5 right-5 lg:bottom-10 lg:right-10">
    <a class="w-fit h-fit rounded-full bg-white  p-3 " target="_blank"
       href="https://www.linkedin.com/in/karim-maskrot-3a49ab216">
        <img class="size-6" src="{{Vite::asset('resources/assets/linkedin.png')}}" alt="">
    </a>
    <a class="w-fit h-fit rounded-full bg-white p-3" target="_blank" href="https://gitlab.com/karimmaskrot">
        <img class="size-6" src="{{Vite::asset('resources/assets/gitlab.png')}}" alt="">
    </a>
</div>

<div class="links z-40 absolute gap-x-4  flex left-5 bottom-5  lg:bottom-10 lg:left-10">
    <a class="w-fit h-fit rounded-xl bg-white  p-3 " download="Maskrot Karim - CV.pdf"
       href="{{asset('storage/cv.pdf')}}">
        <img class="size-6 bg-white text-white" src="{{Vite::asset('resources/assets/download.svg')}}" alt="">
    </a>
</div>

<div class="absolute left-0  right-0 lg:top-5 z-10 mx-auto w-fit">
    <img class=" size-20 md:size-30 lg:size-40" src="{{Vite::asset('resources/assets/km.svg')}}" alt="">
</div>


<div style="background-color: #031a44;
background-image: url('{{Vite::asset('resources/assets/background.svg')}}');
"
     class="h-dvh fade-in w-dvw overflow-hidden py-20 lg:pt-40  flex justify-center bg-cover bg-no-repeat text-white">
    <div class="p-7 w-full lg:w-3/4 scrollbar-disable overflow-y-auto">

        <h1 class="text-3xl font-bold ">
            Politique de Confidentialité
        </h1>
        <h2 class="text-2xl pt-4 font-semibold">
            Dernière mise à jour : {{\Illuminate\Support\Carbon::create(2024, 7, 24)->format('d/m/Y')}}
        </h2>
        <p class="py-4 text-justify">
            Votre confidentialité est importante pour nous. Cette politique de confidentialité explique quelles
            informations
            nous collectons, comment nous les utilisons et comment nous les protégeons.
        </p>


        <h3 class="text-xl font-semibold">1. Informations que Nous Collectons</h3>

        <p class="pt-2 pb-4 text-justify">
            Lorsque vous utilisez notre formulaire de contact, nous pouvons collecter les informations suivantes : <br>
            - Nom <br>
            - Téléphone <br>
            - Adresse e-mail <br>
            - Message
        </p>


        <h3 class="text-xl font-semibold">2. Utilisation des Informations</h3>

        <p class="pt-2 pb-4 text-justify">

            Les informations que nous collectons peuvent être utilisées pour :

            Répondre à vos questions et demandes.
            Améliorer notre site web et nos services.
            Vous envoyer des communications importantes concernant l'utilisation de notre site.
        </p>


        <h3 class="text-xl font-semibold">3. Partage des Informations</h3>
        <p class="pt-2 pb-4 text-justify">
            Nous ne vendons, n’échangeons ni ne transférons vos informations personnelles à des tiers, sauf dans les cas
            suivants :

            Lorsque cela est nécessaire pour répondre à vos demandes.
            Pour se conformer à une obligation légale.
            Pour protéger nos droits, notre propriété ou notre sécurité, ainsi que ceux des autres.
        </p>


        <h3 class="text-xl font-semibold">4. Sécurité des Informations</h3>
        <p class="pt-2 pb-4 text-justify">
            Nous mettons en place des mesures de sécurité appropriées pour protéger vos informations personnelles contre
            tout
            accès non autorisé, modification, divulgation ou destruction.
        </p>


        <h3 class="text-xl font-semibold">5. Utilisation de reCAPTCHA</h3>

        <p class="pt-2 pb-4 text-justify">
            Nous utilisons Google reCAPTCHA pour protéger notre formulaire de contact contre les abus. L'utilisation de
            reCAPTCHA est soumise à
            <a class="text-blue-500 hover:text-blue-600"  href="https://policies.google.com/privacy">la politique de confidentialité</a>
            et aux
            <a class="text-blue-500 hover:text-blue-600" href="https://policies.google.com/terms">conditions d'utilisation</a>
            de Google.
        </p>


        <h3 class="text-xl font-semibold">6. Vos Droits</h3>
        <p class="pt-2 pb-4 text-justify">
            Conformément aux lois en vigueur sur la protection des données, vous avez le droit de :

            Accéder à vos informations personnelles.
            Demander la correction ou la suppression de vos informations personnelles.
            Vous opposer au traitement de vos données personnelles.
            Demander la portabilité de vos données.
            Pour exercer ces droits, veuillez nous contacter à l'adresse suivante : karimmaskrot@gmail.com
        </p>


        <h3 class="text-xl font-semibold">7. Modifications de cette Politique de Confidentialité</h3>
        <p class="pt-2 pb-4 text-justify">

            Nous nous réservons le droit de mettre à jour cette politique de confidentialité à tout moment. Les
            modifications
            prendront effet immédiatement après leur publication sur cette page. Nous vous encourageons à consulter
            régulièrement cette page pour rester informé des éventuelles modifications.
        </p>

        <h3 class="text-xl font-semibold">8. Nous Contacter</h3>
        <p class="pt-2 pb-4 text-justify">

            Si vous avez des questions concernant cette politique de confidentialité, veuillez nous contacter à
            l'adresse email suivante : <br>
            karimmaskrot@gmail.com
        </p>
    </div>

</div>
</body>

</html>
