<main
  class="min-h-max relative bg-cover bg-center flex flex-row"
  style="background-image: url('{{ asset('/svg/bg_contacto.svg') }}')"
>
  <div
    class="w-full lg:w-[54%] xl:w-[50%] 2xl:w-[48%] flex flex-col justify-center items-center px-3 py-28"
  >
    <h1 class="text-black font-extrabold text-5xl sm:text-6xl mt-4">
      Contactanos
    </h1>

    <p class="font-medium mt-10 text-center">
      Bienvenido a nuestra página de contacto, el lugar donde nos encantaría
      escucharte. ¿Tienes preguntas o comentarios? Estamos aquí para ayudarte.
      Completa el formulario a continuación y nos pondremos en contacto contigo
      lo antes posible
    </p>
    <div class="flex flex-col gap-y-2 w-4/5 my-8">
      <h2 class="text-center font-black text-2xl">Completa el formulario</h2>
    </div>
    <label for="tipoPersona" class="font-bold">Tipo de persona:</label>
    <div class="flex flex-col md:flex-row justify-center items-center">
      <div
        class="flex flex-col items-center gap-3 px-8 py-5 w-8 md:w-auto h-12 bg-[#E9A825] rounded-xl shadow-2xl shadow-yellow-900 border border-white hover:bg-black hover:text-white cursor-pointer hover:shadow-gray-950 transition-colors duration-500"
        style="
          margin-bottom: 40px;
          margin-top: 20px;
          margin-right: 10px;
          font-weight: bold;
        "
      >
        <h1><a href="{{ route('contacto-personas') }}">PERSONA NATURAL</a></h1>
      </div>

      <div
        class="flex flex-col items-center gap-3 px-8 py-5 w-8 md:w-auto h-12 bg-[#E9A825] rounded-xl shadow-2xl shadow-yellow-900 border border-white hover:bg-black hover:text-white cursor-pointer hover:shadow-gray-950 transition-colors duration-500"
        style="
          margin-bottom: 40px;
          margin-top: 20px;
          margin-left: 20px;
          font-weight: bold;
        "
      >
        <h1><a href="{{ route('contacto-empresa') }}">PERSONA CON EMPRESA</a></h1>
      </div>
    </div>
  </div>
  <!--
      <select
        name="tipoPersona"
        id="tipoPersona"
        class="bg-black p-2 rounded-lg cursor-pointer focus:outline-none text-white shadow-lg shadow-gray-700"
      >
        <option value="unselect" selected>Elige una opcion:</option>
        <option value="personaNatural">Persona natural</option>
        <option value="personaEmpresa">Persona con empresa</option>
      </select>
    </div>-->

  <!-- Image contact -->
  <div class="w-0 lg:w-[46%] xl:w-[50%] 2xl:w-[52%] overflow-hidden">
    <div
      class="relative w-full h-full -skew-x-12 ms-[158px] shadow-xl shadow-gray-950 overflow-hidden"
    >
      <div
        class="absolute bg-cover bg-center skew-x-12 top-0 bottom-0 right-0 -left-[155px]"
        style="background-image: url('{{ asset('/images/bg_contact.jpg') }} ')"
      ></div>
    </div>
  </div>
</main>
