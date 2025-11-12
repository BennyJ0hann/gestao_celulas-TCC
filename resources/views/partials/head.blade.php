<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>{{ $title ?? config('app.name') }}</title>

<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<style>
    /* Garantir que os ícones Font Awesome apareçam */
    .fas, .far, .fal, .fab, .fa {
        font-family: "Font Awesome 6 Free" !important;
        font-weight: 900 !important;
        display: inline-block !important;
        font-style: normal !important;
        font-variant: normal !important;
        text-rendering: auto !important;
        line-height: 1 !important;
    }
    .far {
        font-weight: 400 !important;
    }
    
    /* Garantir que checkboxes tenham fundo branco quando desmarcados */
    input[type="checkbox"] {
        background-color: #ffffff !important;
        background: #ffffff !important;
        border: 2px solid #d1d5db !important;
        appearance: checkbox !important;
        -webkit-appearance: checkbox !important;
        -moz-appearance: checkbox !important;
        width: 1.25rem !important;
        height: 1.25rem !important;
        accent-color: #2563eb !important;
        color-scheme: light !important;
    }
    
    /* Forçar fundo branco quando não está marcado */
    input[type="checkbox"]:not(:checked) {
        background-color: #ffffff !important;
        background: #ffffff !important;
        border-color: #d1d5db !important;
    }
    
    input[type="checkbox"]:checked {
        background-color: #2563eb !important;
        background: #2563eb !important;
        border-color: #2563eb !important;
    }
    
    /* Para WebKit (Chrome, Safari, Edge) */
    input[type="checkbox"]::-webkit-appearance {
        -webkit-appearance: checkbox !important;
        background-color: #ffffff !important;
        background: #ffffff !important;
    }
    
    input[type="checkbox"]:not(:checked)::-webkit-appearance {
        background-color: #ffffff !important;
        background: #ffffff !important;
    }
    
    /* Para Firefox */
    input[type="checkbox"] {
        -moz-appearance: checkbox !important;
    }
    
    input[type="checkbox"]:not(:checked) {
        background-color: #ffffff !important;
        background: #ffffff !important;
    }
    
    /* Garantir que radio buttons tenham fundo branco quando não selecionados */
    input[type="radio"] {
        background-color: #ffffff !important;
        background: #ffffff !important;
        border: 2px solid #d1d5db !important;
        appearance: radio !important;
        -webkit-appearance: radio !important;
        -moz-appearance: radio !important;
        color-scheme: light !important;
    }
    
    input[type="radio"]:not(:checked) {
        background-color: #ffffff !important;
        background: #ffffff !important;
        border-color: #d1d5db !important;
    }
    
    input[type="radio"]:checked {
        background-color: #2563eb !important;
        background: #2563eb !important;
        border-color: #2563eb !important;
        accent-color: #2563eb !important;
    }
    
    /* Estilo para x-cloak do Alpine.js */
    [x-cloak] {
        display: none !important;
    }
</style>

@vite(['resources/css/app.css', 'resources/js/app.js'])
@livewireStyles
@fluxAppearance
