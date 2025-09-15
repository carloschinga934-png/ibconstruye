<main
  class="min-h-max relative bg-cover bg-center flex flex-row sm:flex-row"
  style="background-image: url('{{ asset('/svg/bg_contacto.svg') }}')"
>
  <div
    class="w-full sm:w-[54%] lg:w-[48%] xl:w-[50%] 2xl:w-[48%] flex flex-col justify-center items-center px-3 py-28 sm:py-28"
  >
    <h1 class="text-black font-extrabold text-5xl sm:text-6xl mt-4">
      Contáctanos
    </h1>

    <!-- ************** FORMULARIO PARA PERSONA NATURAL ***************** -->
    <!-- <div id="form_persona_natural" class="hidden w-full mt-4"> -->
    <div class="mt-8" id="form_persona_natural">
      <form
        id="form_contact_persona"
        class="form_persona_natural"
        method="post"
      >
        @csrf
        <div class="flex flex-col sm:flex-row justify-center gap-4 w-full">
          <div class="flex flex-col gap-y-2 w-full sm:w-1/2">
              <label for="nombresPersona" class="font-bold">Nombres y apellidos:</label>
              <input type="text" name="nombresPersona" id="nombresPersona" placeholder="Ingrese su nombre completo" class="px-4 py-2 bg-black rounded-lg focus:outline-none placeholder:text-gray-500 text-white shadow-lg shadow-gray-700 w-full" autocomplete="off" required>
          </div>
          <div class="flex flex-col gap-y-2 w-full sm:w-1/2">
              <label for="emailPersona" class="font-bold">Email:</label>
              <input type="email" name="emailPersona" id="emailPersona" placeholder="example@mail.com" class="px-4 py-2 bg-black rounded-lg focus:outline-none placeholder:text-gray-500 text-white shadow-lg shadow-gray-700 w-full" required>
          </div>
      </div>
      
      <div class="flex flex-col sm:flex-row justify-center gap-4 w-full mt-6">
          <div class="flex flex-col gap-y-2 w-fullw sm:w-1/2 relative text-white">
              <label for="celularPersona" class="font-bold text-black">Celular:</label>
              <input type="text" name="celularPersona" id="celularPersona" placeholder=" ej:922545301" class="ps-[62px] py-2 bg-black rounded-lg focus:outline-none placeholder:text-gray-500 shadow-lg shadow-gray-700 w-full" autocomplete="off" pattern="[9][0-9]{8}" maxlength="9" minlength="9" required>
              <span class="absolute pe-1 left-[7px] top-10 border-r-2 border-white font-bold">(+51)</span>
              <p id="alert_cel_persona" class="hidden text-red-600 text-sm font-bold"></p>
          </div>
          <!-- Added 19/04/2024 -->
          <div class="flex flex-col gap-y-2 w-full sm:w-1/2">
              <label for="servicioPersona" class="font-bold">Tipo de servicio a consultar:</label>
              <select id="servicioPersona" name="servicioPersona" class="bg-black p-2 rounded-lg cursor-pointer focus:outline-none text-white shadow-lg shadow-gray-700 w-full" required>
                  <option selected value="unselect">Elige un servicio:</option>
                  <option value="Construcción de proyecto casa.">
                    Construcción de proyecto casa.
                  </option>
                  <option value="Construcción de proyecto edificio.">
                    Construcción de proyecto edificio.
                  </option>
                  <option value="Construcción de local comercial.">
                    Construcción de local comercial.
                  </option>
                  <option value="Construcción de local industrial.">
                    Construcción de local industrial.
                  </option>
                  <option value="Remodelación de casa.">
                    Remodelación de casa.
                  </option>
                  <option value="Remodelación de departamento.">
                    Remodelación de departamento.
                  </option>
                  <option value="Remodelación de local comercial.">
                    Remodelación de local comercial.
                  </option>
                  <option value="Remodelación de ambientes específicos de tu propiedad o inmueble.">
                    Remodelación de ambientes específicos de tu propiedad o inmueble.
                  </option>
                  <option value="Elaboración de anteproyecto de arquitectura e ingeniería.">
                    Elaboración de anteproyecto de arquitectura e ingeniería.
                  </option>
                  <option value="Mantenimiento de inmueble.">
                    Mantenimiento de inmueble.
                  </option>
                  <option value="Otros (especificar)">
                    Otros (especificar)
                  </option>
                  
              </select>
          </div>
      </div>
      
        <div class="flex flex-col sm:flex-row justify-center gap-4 w-full mt-8">
          <div class="flex flex-col gap-y-2 w-full sm:w-5/12">
            <label for="departamento" class="font-bold"
              >Departamento</label
            >
            <select
              name="departamento"
              id="departamento"
              onchange="actualizarProvincias()"
            >
              <option value disabled selected="">
                Seleccione su Departamento
              </option>
              <!-- Aquí se agregarían dinámicamente las opciones de departamento -->
            </select>
          </div>
          <div class="flex flex-col gap-y-2 w-full sm:w-5/12">
            <label for="provincia" class="font-bold">Provincia</label>
            <select
              name="provincia"
              id="provincia"
              onchange="actualizarDistritos()"
            >
              <option value disabled selected="">
                Seleccione su Provincia
              </option>
              <!-- Aquí se agregarían dinámicamente las opciones de provincia -->
            </select>
          </div>

          <div class="flex flex-col gap-y-2 w-full sm:w-5/12">
            <label for="distrito" class="font-bold">Distrito</label>
            <select name="distrito" id="distrito">
              <option value disabled selected="">Seleccione su Distrito</option>
              <!-- Aquí se agregarían dinámicamente las opciones de distrito -->
            </select>
          </div>
        </div>

        <div class="flex flex-col gap-3 w-full mt-6">
          <label for="messagePersona" class="font-bold ms-0 sm:ms-16"
            >Mensaje:
          </label>
          <textarea
            name="messagePersona"
            rows="4"
            id="messagePersona"
            placeholder="Escribenos un mensaje.."
            class="rounded-lg bg-black text-white placeholder:text-gray-500 px-3 py-2 shadow-lg shadow-gray-700 w-full sm:w-[85%] mx-auto focus:outline-none"
            required
          ></textarea>
        </div>

        <div
          class="flex flex-row justify-center gap-4 w-full mt-8 px-6 sm:px-10"
        >
          <input
            type="checkbox"
            class="h-7 w-7 sm:h-5 sm:w-5 cursor-pointer"
            name="checkPersona"
            id="checkPersona"
            required
          />
          <p class="text-sm font-black">
            Aceptar las
            <a href="#" class="text-blue-700 font-black underline"
              >condiciones y términos detallados en la sección política de
              tratamiento de datos personales</a
            >
          </p>
        </div>

        <button
          type="submit"
          id="button_persona"
          class="bg-[#E9A825] w-full py-3 rounded-lg border border-gray-800 hover:bg-yellow-700 hover:text-white text-lg transition-colors duration-500 font-bold shadow-lg shadow-yellow-800 flex items-center justify-center gap-x-2 mt-2"
        >
          <div
            id="loading_persona"
            class="hidden border-t-transparent w-5 h-5 border-2 border-black rounded-full animate-spin"
          ></div>

          <span
            class="spinner-border spinner-border-sm"
            id="spinnerPersona"
            role="status"
            aria-hidden="true"
            style="
              width: 1.4rem;
              height: 1.4rem;
              margin-right: 8px;
              display: none;
            "
          ></span>
          <span id="text_persona">Enviar</span>
        </button>
      </form>
    </div>
  </div>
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