<div style="background: rgb(5,67,7);
background: linear-gradient(45deg, rgba(5,67,7,0.19931722689075626) 1%, rgba(21,133,30,0.35898109243697474) 38%, rgba(36,213,32,0.38139005602240894) 100%);"
     id="projects" class="hidden h-full w-full justify-center flex-col items-center gap-y-4 text-white">

    <div class="px-5 md:px-10 h-3/4 m-2 rounded-xl sm:h-1/2 md:h-3/5 flex flex-col gap-y-4">
        <div
            class=" cards h-full  overflow-y-auto flex flex-wrap gap-5 justify-center items-center">
            <div class="card bg-white w-full md:w-1/4 text-black overflow-hidden border flex-col rounded-xl flex">
                <div class="card-header flex justify-center p-4 h-fit">
                    <img class="h-20" src="{{Vite::asset('resources/assets/beez.svg')}}" alt="">
                </div>
                <div class="card-content flex flex-col p-5">
                    <a href="/test"
                       class="text-2xl py-2 font-bold border-b-2 hover:text-yellow-700 hover:border-yellow-700 border-black">
                        Beez
                        <span class="font-medium text-sm text-white px-2 py-1 bg-green-500 rounded-xl badge">
                            en cours
                        </span>
                    </a>

                    <p class="text-justify pt-5 font-semibold ">
                        Beez est un projet CRM conçu pour faciliter la gestion d'entreprise. Inspiré par l'efficacité et
                        la collaboration des abeilles, Beez offre une interface intuitive et des
                        outils puissants pour optimiser la communication, la gestion des tâches et la relation client.
                        En centralisant toutes les informations essentielles, Beez permet aux équipes de travailler en
                        harmonie, de manière aussi organisée et productive qu'une ruche d'abeilles.
                    </p>

                </div>
                <div class="icons pb-3 px-3 flex justify-between">
                    <div class="icon flex items-center justify-between flex-col">
                        <img class="h-16 w-auto" src="{{Vite::asset('resources/assets/laravel-logo.svg')}}"
                             alt="">
                        <h4 class="font-bold">Laravel 11</h4>
                    </div>

                    <div class="icon flex items-center flex-col">
                        <img class="h-16 w-auto" src="{{Vite::asset('resources/assets/vue-logo.png')}}" alt="">
                        <h4 class="font-bold">Vue 3</h4>
                    </div>

                    <div class="icon flex items-center flex-col">
                        <img class="h-16 w-auto" src="{{Vite::asset('resources/assets/nuxt-logo.png')}}" alt="">
                        <h4 class="font-bold">Nuxt 3</h4>
                    </div>
                    <div class="icon flex items-center flex-col">
                        <img class="h-16 w-auto p-3.5"
                             src="{{Vite::asset('resources/assets/tailwind-logo.png')}}" alt="">
                        <h4 class="text-center font-bold">Tailwindcss</h4>
                    </div>
                </div>
            </div>
            <div class="card bg-white w-full md:w-1/4 text-black overflow-hidden  border flex-col rounded-xl flex">
                <div class="card-header flex justify-center p-4 h-fit">
                    <img class="h-20" src="{{Vite::asset('resources/assets/nymphea.png')}}" alt="">
                </div>
                <div class="card-content flex flex-col p-5">
                    <a href="https://nymphea.karim-maskrot.fr/" target="_blank"
                       class="text-2xl py-2 font-bold border-b-2 hover:text-red-200 hover:border-red-200 border-black">
                        Nymphea
                    </a>

                    <p class="text-justify pt-5 font-semibold ">

                        J'ai réalisé un site vitrine pour le fleuriste Nymphéa, boutique situé à Hagondange, conçu pour présenter ses services et ses
                        produits de manière claire et fonctionnelle. Le site inclut des sections pour les photos des
                        arrangements floraux, les descriptions des services proposés, et l'emplacement de sa boutique.
                        Ce projet vise à offrir une plateforme simple et efficace pour
                        que les clients découvrent les compositions du fleuriste.
                    </p>

                </div>
                <div class="icons pb-3 flex">
                    <div class="icon flex items-center justify-between flex-col">
                        <img class="h-16 w-auto" src="{{Vite::asset('resources/assets/laravel-logo.svg')}}"
                             alt="">
                        <h4 class="font-bold">Laravel 9</h4>
                    </div>

                    <div class="icon flex items-center flex-col">
                        <img class="h-16 w-auto p-3.5"
                             src="{{Vite::asset('resources/assets/tailwind-logo.png')}}" alt="">
                        <h4 class="text-center font-bold">Tailwindcss</h4>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
