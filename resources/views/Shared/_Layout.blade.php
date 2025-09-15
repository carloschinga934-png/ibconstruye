
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="{{ asset('/images/ICO.png') }}" type="image/x-icon" />

    <link rel="stylesheet" type="text/css" href="{{ asset('css/output.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/styles.css') }}">

    <title>Ibconstruye</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css" />
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-5767GLPQRZ"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-5767GLPQRZ');
</script>
</head>


<body>

    @include('Shared.partials.header')

    <div class="container-fluid" style="flex: 1;">
        <main role="main">
            {!! $renderBody !!}
        </main>
    </div>

    @include('Shared.partials.footer')
    <!-- ⭐ AGREGADO: Widget del Chatbot (solo en página principal) -->
    @if(request()->is('/'))
        @include('chatbot.widget')
    @endif

    <!-- <script src="{{ asset('js/funtionality.js') }}"></script> -->
    <script src="{{ asset('js/main.js') }}"></script>
    <script src="{{ asset('js/formStore.js') }}"></script>
    <script src="{{ asset('js/send-message.js') }}"></script>
    <!-- JavaScript para cargar los iconos de Font Awesome -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/js/all.min.js"></script>
    <script src="{{ asset('js/validations.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


</body>
</html>



