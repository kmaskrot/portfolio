<div style="background: rgb(59,5,67);
background: linear-gradient(135deg, rgba(59,5,67,0.19931722689075626) 1%, rgba(115,21,133,0.35898109243697474) 38%, rgba(202,32,213,0.38139005602240894) 100%);" id="contact" class="hidden  z-10 text-white h-full w-full  justify-center pt-10  flex-col items-center ">
    <div class="scrollbar-disable px-5 flex flex-col md:flex-row flex h-3/4 w-full overflow-y-auto">
        <div class="networks flex flex-col items-center w-full">
            <h3 style="color: #38e7d1" class="font-semibold text-center text-2xl ">Vous pouvez me contacter via ces réseaux</h3>

            <div class="links  gap-x-4  flex justify-center p-10">
                <a class="w-fit h-fit rounded-xl bg-white  p-2 " target="_blank" href="https://www.linkedin.com/in/karim-maskrot-3a49ab216">
                    <img class="size-7" src="{{Vite::asset('resources/assets/linkedin-pink.png')}}" alt="">
                </a>
                <a class="w-fit h-fit rounded-xl bg-white p-2" target="_blank" href="https://www.instagram.com/maskrotkarim/">
                    <img class="size-7" src="{{Vite::asset('resources/assets/instagram.png')}}" alt="">
                </a>
                <a class="w-fit h-fit rounded-xl bg-white p-2" target="_blank" href="https://x.com/Abdeliloush">
                    <img class="size-7" style="color: #FF15FF" src="{{Vite::asset('resources/assets/x.png')}}" alt="">
                </a>
            </div>
            <hr class="w-1/3 border-2">
            <div class="flex flex-col gap-y-4 pt-10">
                <a href="mailto:karimmaskrot@gmail.com" class="contact-group p-2 px-7 rounded-2xl gap-x-4 bg-white text-black flex items-center ">
                    <img class="size-7" style="color: #FF15FF" src="{{Vite::asset('resources/assets/email.png')}}" alt="">
                    <span class="font-bold"> karimmaskrot@gmail.com </span>
                </a>

                <a href="tel:+33627661818" class="contact-group p-2 px-3 rounded-2xl gap-x-4 bg-white text-black flex items-center">
                    <img class="size-7" style="color: #FF15FF" src="{{Vite::asset('resources/assets/phone.png')}}" alt="">
                    <span class="font-bold"> +33 6 27 66 18 18</span>
                </a>
            </div>
        </div>
        <div class="mx-5 flex py-7 flex-row md:flex-col items-center">
            <div style="background: #eefcfb" class="mx-3 my-1 h-px md:w-px w-full md:h-full border border-white bg-white dark:bg-navy-500"></div>
            <div style="color: #38e7d1" class="my-4 text-2xl tex-center font-semibold">
                OU
            </div>
            <div style="background: #eefcfb" class="mx-3 my-1 h-px md:w-px w-full md:h-full border border-white bg-white dark:bg-navy-500 "></div>
        </div>
        <div class="w-full md:px-10 flex flex-col items-center">
            <h3 style="color: #38e7d1" class="font-semibold text-center text-2xl">
                M'envoyer directement un message
            </h3>
            <small class="text-sm text-cyan-200">(répond dans les 24h)</small>

            <form id="contact-form" action="{{route('api.send-message')}}" class="p-5" method="POST">
                <input type="hidden" name="recaptcha_token" id="recaptcha_token">
                <div class="form-group flex flex-col">
                    <label class="font-semibold text-lg" for="name">Nom
                        <span class="text-red-700 align-middle">*</span>
                    </label>
                    <input id="name" class="p-2 rounded text-black" type="text" placeholder="John Doe" required>
                </div>

                <div class="form-group flex flex-col pt-5">
                    <label class="font-semibold text-lg" for="email">Téléphone
                    </label>
                    <input id="phone" class="p-2 rounded text-black" type="text" placeholder="XX XX XX XX XX XX" required>
                </div>

                <div class="form-group flex flex-col pt-5">
                    <label class="font-semibold text-lg" for="email">Email
                        <span class="text-red-700 align-middle">*</span>
                    </label>
                    <input id="email" class="p-2 rounded text-black" type="email" placeholder="john@example.com" required>
                </div>

                <div class="form-group flex flex-col py-5">
                    <label class="font-semibold text-lg" for="message">Message
                        <span class="text-red-700 align-middle">*</span>
                    </label>
                    <textarea id="message" class="p-2 rounded text-black" placeholder="Comment vas-tu ?" name="" cols="20" rows="6" required></textarea>

                </div>
                <div class="text-xs text-justify">
                    * Ce site est protégé par reCAPTCHA.
                    <a class="text-blue-500 hover:text-blue-600"  href="https://policies.google.com/privacy">La Politique de confidentialité</a>
                    et
                    <a class="text-blue-500 hover:text-blue-600" href="https://policies.google.com/terms">les Conditions d'utilisation</a>
                    de Google s'appliquent.
                </div>

                <div class="text-xs text-justify pt-5">
                    ** En soumettant ce formulaire, vous acceptez que vos informations soient traitées conformément à notre
                    <a class="text-blue-500 hover:text-blue-600"  href="{{route('privacy-policy')}}">politique de confidentialité</a>.

                </div>


                <button type="submit" class="mt-5 px-3 font-semibold py-2 bg-green-600 hover:bg-green-700 rounded">Envoyer</button>

            </form>
        </div>
    </div>
</div>
