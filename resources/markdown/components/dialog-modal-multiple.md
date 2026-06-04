# Uso del componente «dialog-modal-multiple» en Laravel

Éste es un  modelo que va dirigido a dos o más dialogos desplegables 
dentro de una sola vista de Laravel, por lo que se utiliza de la siguiente manera:

```php
{{--- modal-modal1 ---}}
<x-button class="mb-7" type="button" id="abrirmodal-modal1" icon="fa-solid fa-plus-large">
    boton para abrir el modal-modal1
</x-button>

{{--- modal-modal2 ---}}
<x-button class="mb-7" type="button" id="abrirmodal-modal2" icon="fa-solid fa-plus-large">
    boton para abrir el modal-modal2
</x-button>

{{--- modal-modal1 ---}}
<x-dialog-modal-multiple class="transition-all" id="modal-modal1">
    <x-slot:title>
        {{--- Título del modal ---}}
    </x-slot:title>
    <x-slot:content>
        {{--- Cuerpo del modal ---}}
    </x-slot:content>
    <x-slot:botones>
        {{--- Texto del boton de enviar, guardar, registrar, etc ---}}
    </x-slot:botones>
</x-dialog-modal-multiple>

{{--- modal-modal2 ---}}
<x-dialog-modal-multiple class="transition-all" id="modal-modal2">
    <x-slot:title>
        {{--- Título del modal ---}}
    </x-slot:title>
    <x-slot:content>
        {{--- Cuerpo del modal ---}}
    </x-slot:content>
    <x-slot:botones>
        {{--- Texto del boton de enviar, guardar, registrar, etc ---}}
    </x-slot:botones>
</x-dialog-modal-multiple>

{{--- Componente de JavaScript para la funcionalidad ---}}
@vite(['resources/js/modalesmultiples.js'])
```

De esa manera se puede hacer los múltiples modales, un ejemplo si queremos hacer un tercer 
modal solo tendriamos que crear otro boton y dialogo cambiando el `abrirmodal-modal2` por 
`abrirmodal-nuevoModal` al igual que el dialogo, cambiando el `modal-modal2` por `modal-nuevoModal`.

> Algo que hay que tener en cuenta si no te diste cuenta, es que lo útimo, es decir despues del guión "-",
es que va el nombre del dialogo, por lo que el boton que abre éste dialogo y el dialogo deben tener el mismo 
nombre, porque si cambia por una mayúscula, minuscula o número, no lo va a abrir porque está buscando otro 
boton u otro dialogo con ese parámetro de identificador.

Lo mas comun que se usa este dialogo, son en formularios múltiples, por lo que se vería algo así:
```php
<x-button class="mb-7" type="button" id="abrirmodal-modal1" icon="fa-solid fa-plus-large">Registro</x-button>

{{-- ===================================================================== --}}

<x-button class="mb-7" type="button" id="abrirmodal-modal2" icon="fa-solid fa-plus-large">Registro Dos</x-button>

{{-- ===================================================================== --}}

<x-dialog-modal-multiple class="transition-all" form="registro" id="modal-modal1">
    <x-slot:title>
        {{ mb_strtoupper(trim('registro uno'), 'UTF-8') }}
    </x-slot:title>
    <x-slot:content>
        <form action="/ruta-formulario-uno" method="post" id="registro" class="registro">
            @csrf
            <x-label class="mt-3">Ingresa información</x-label>
            <x-input-form type="text" name="texto" :value="old('texto')" />
        </form>
    </x-slot:content>
    <x-slot:botones form="registro">
        {{ ucwords('aceptar') }}
    </x-slot:botones>
</x-dialog-modal-multiple>

{{-- ===================================================================== --}}

<x-dialog-modal-multiple class="transition-all" form="registro-dos" id="modal-modal2">
    <x-slot:title>
        {{ mb_strtoupper(trim('registro dos'), 'UTF-8') }}
    </x-slot:title>
    <x-slot:content>
        <form action="/ruta-formulario-dos" method="POST" id="registro-dos" class="registro-dos">
            @csrf
            <x-label class="mt-3">Ingresa números</x-label>
            <x-input class="bg-transparent mt-2" type="number" name="numero"
                placeholder="Ingrese numeros" required autocomplete="off" />
        </form>
    </x-slot:content>
    <x-slot:botones form="registro-dos">
        {{ ucwords('enviar') }}
    </x-slot:botones>
</x-dialog-modal-multiple>

@vite(['resources/js/modalesmultiples.js'])
```
