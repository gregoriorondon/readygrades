<div class="min-h-screen flex flex-row sm:justify-center md:items-center pt-6 sm:pt-0 bg-white">
    <div class="w-full lg:max-w-[55%] mt-6 md:mt-none px-[10%] py-4 bg-white overflow-hidden">
        <div>
            <div class="flex items-center justify-center mb-7">
                <img src="{{ Vite::asset('resources/images/logo_simple.svg')}}" alt="Simple Logo del sistema" style="width: 200px" class=" lg:hidden" >
            </div>
            <div class="flex justify-center mb-7">
                <x-button id="btn-consultar" about="full" type="button" icon="fas fa-search" class="mr-1">
                    Consultar
                </x-button>
                <x-button id="btn-empleados" about="full" type="button" icon="fas fa-shield-check" class="ml-1 bg-transparent !text-zinc-700 hover:!text-white">
                    Empleados
                </x-button>
            </div>
        </div>
        <div id="login" class="block">
            <h1 style="font-size: 40px; font-weight: 700; color: #4272D8;"
                class="font-staat uppercase leading-none tracking-normal">Ver sus Datos Académicos
            </h1>
            <p class="font-inter mb-7">Introduzca una cédula válida, compuesta únicamente por números, sin incluir caracteres especiales.</p>
            <x-validation-errors class="my-4" />
            <form method="POST" action="/detalles-estudiante">
                @csrf
                <div>
                    <x-input class="bg-transparent" type="number" name="cedula" placeholder="Ingrese su Cédula" autocomplete="off" autofocus required value="{{ old('cedula') }}" />
                    <x-input-error name="cedula" />
                </div>
                <div>
                    @if ($nucleos->isEmpty())
                        <x-select-form disabled class="text-black/30">
                            <option value="none">{{ ucwords('aún no existe ningún núcleo académico') }}</option>
                        </x-select-form>
                    @else
                        <x-select-form name="nucleo_id">
                            <option value="none" selected disabled hidden>{{ ucwords('seleccione el núcleo académico') }}</option>
                            @foreach ($nucleos as $nucleo)
                                <option value="{{ $nucleo->id }}">{{ ucwords($nucleo->nucleo) }}</option>
                            @endforeach
                        </x-select-form>
                        <x-input-error name="nucleo_id" />
                    @endif
                </div>
                <div class="flex items-center justify-end mt-4">
                <x-button-login class="mt-7">
                    Ver sus Datos Académicos
                </x-button-login>
            </div>
            </form>
                <br>
            @if ($inscripcion !== null)
                <x-button-a link="inscribirse" class="mt-7 w-full font-inter !block text-center !text-white !text-sm">
                    Inscribirse Por Primera Vez
                </x-button-a>
            @endif
            <div class="warni">
                <span class="war1 font-inter">Tenga en cuenta que si intenta copiar o tomar alguna foto de las notas que quiere visualizar</span>
                <span class="war2 font-inter">NO TIENEN NINGÚN VALOR ACADÉMICO LEGAL</span>
            </div>
        </div>
        <div id="student" class="hidden">
            <x-login-name>
                Iniciar Sesión
            </x-login-name>

            <form method="POST" action="/login">
                @csrf
                <div>
                    <x-input type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="Usuario o Correo" />
                    <x-input-error name="email" />
                </div>
                <div class="mt-4">
                    <div class="relative">
                        <x-input id="password" class="rounded-md pr-24 border-gray-300 block mt-1 w-full" type="password" name="password" required autocomplete="current-password" placeholder="Contraseña" />
                        <button class="passbtn font-inter bg-gray-200 text-sm text-gray-600 hover:text-gray-900 absolute rounded-md right-px top-1/2 -translate-y-1/2 p-2.5" type="button"><i class="fa-regular fa-eye"></i>Mostrar</button>
                        <button class="passbtnhidde hidden font-inter bg-gray-200 text-sm text-gray-600 hover:text-gray-900 absolute rounded-md right-px top-1/2 -translate-y-1/2 p-2.5" type="button"><i class="fa-regular fa-eye-slash"></i>Ocultar</button>
                        @vite(['resources/js/password-show-hide.js'])
                    </div>
                </div>
                <div class="flex items-center justify-end mt-4">
                    <x-button-login class="mt-7">
                            Iniciar Sesión
                    </x-button-login>
                </div>
            </form>
            <div class="pt-[13%] text-center font-inter text-[#7B7B7B]">
                <span class="font-inter">Si no esta registrado, diríjase al A.R.S.C.E</span>
            </div>
        </div>
    </div>

    <div class="hidden w-[35%] m-[21px] lg:block">
        <x-authentication-card-logo />
    </div>
</div>
<x-minifoot />
<script>
document.addEventListener('DOMContentLoaded', () => {
    const STORAGE_KEY = 'vista_seleccionada';

    const btnConsultar = document.getElementById('btn-consultar');
    const btnEmpleados = document.getElementById('btn-empleados');

    const vistaConsultar = document.getElementById('login');
    const vistaEmpleados = document.getElementById('student');

    const activeClasses = ['!text-white'];
    const inactiveClasses = ['bg-transparent', '!text-zinc-700', 'hover:!text-white'];

    function setActiveButton(activeBtn, inactiveBtn) {
        activeBtn.classList.remove(...inactiveClasses);
        activeBtn.classList.add(...activeClasses);

        inactiveBtn.classList.remove(...activeClasses);
        inactiveBtn.classList.add(...inactiveClasses);
    }

    function mostrarVista(vista, guardarEnStorage = true) {
        const esEmpleados = vista === 'empleados';

        vistaConsultar.classList.toggle('hidden', esEmpleados);
        vistaConsultar.classList.toggle('block', !esEmpleados);

        vistaEmpleados.classList.toggle('hidden', !esEmpleados);
        vistaEmpleados.classList.toggle('block', esEmpleados);

        if (esEmpleados) {
            setActiveButton(btnEmpleados, btnConsultar);
        } else {
            setActiveButton(btnConsultar, btnEmpleados);
        }

        if (guardarEnStorage) {
            try {
                localStorage.setItem(STORAGE_KEY, esEmpleados ? 'empleados' : 'consultar');
            } catch (e) {
            }
        }
    }

    btnConsultar?.addEventListener('click', () => mostrarVista('consultar', true));
    btnEmpleados?.addEventListener('click', () => mostrarVista('empleados', true));

    let vistaGuardada = 'consultar';
    try {
        const valor = localStorage.getItem(STORAGE_KEY);
        if (valor === 'empleados' || valor === 'consultar') {
            vistaGuardada = valor;
        }
    } catch (e) {
        vistaGuardada = 'consultar';
    }

    mostrarVista(vistaGuardada, false);
});
</script>
