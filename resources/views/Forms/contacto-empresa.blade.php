<main
  class="min-h-max relative bg-cover bg-center flex flex-row"
  style="background-image: url('{{ asset('/svg/bg_contacto.svg') }}')"
>
  <div
    class="w-full lg:w-[54%] xl:w-[50%] 2xl:w-[48%] flex flex-col justify-center items-center px-3 py-28"
  >
    <h1 class="text-black font-extrabold text-5xl sm:text-6xl mt-4">
      Contáctanos
    </h1>
    <!-- ********** FORMULARIO PARA EMPRESAS ********************** -->
    <!--<div id="form_persona_empresa" class="hidden w-full mt-4 px-2 sm:px-0">-->
    <div class="mt-8" id="form_persona_empresa">
      <form
        id="form_contact_empresa"
        class="form_persona_empresa"
        method="post"
      >
        @csrf
        <div class="flex flex-col sm:flex-row justify-center gap-4 w-full">
          <div class="flex flex-col gap-y-2 w-full sm:w-5/12">
            <label for="empresa" class="font-bold">Empresa:</label>
            <input
              type="text"
              name="empresa"
              id="empresa"
              placeholder="Nombre de tu empresa"
              autocomplete="off"
              class="px-4 py-2 bg-black rounded-lg focus:outline-none placeholder:text-gray-500 text-white shadow-lg shadow-gray-700"
              required
            />
          </div>

          <div class="flex flex-col gap-y-2 w-full sm:w-5/12">
            <label for="rubro" class="font-bold">Rubro de la empresa:</label>
            <select
              type="text"
              id="rubro"
              name="rubro"
              class="p-2 bg-black rounded-lg focus:outline-none cursor-pointer text-white font-medium shadow-lg shadow-gray-700"
              required
            >
              <option value="" selected>Seleccione un rubro</option>
              <option value="Construccion">Construccion</option>
              <option value="Electricidad">Electricidad</option>
              <option value="Hidrocarburos">Hidrocarburos</option>
              <option value="Industrial">Industrial</option>
              <option value="Ingenieria">Ingenieria</option>
              <option value="Mineria">Mineria</option>
              <option value="Otros">Otros</option>
            </select>
          </div>
        </div>

        <div class="flex flex-col sm:flex-row justify-center gap-4 w-full mt-6">
          <div class="flex flex-col gap-y-2 w-full sm:w-5/12">
            <label for="ruc" class="font-bold">RUC:</label>
            <input
              type="text"
              name="ruc"
              id="ruc"
              placeholder="ej:20556778994"
              autocomplete="off"
              class="px-4 py-2 bg-black rounded-lg focus:outline-none placeholder:text-gray-500 text-white shadow-lg shadow-gray-700"
              onkeypress="return valideKey(event);"
              maxlength="11"
              minlength="11"
              required
            />
            <p id="alert_ruc" class="hidden text-red-600 text-sm font-bold"></p>
          </div>
          <div class="flex flex-col gap-y-2 w-full sm:w-5/12">
            <label for="cargo" class="font-bold">Cargo:</label>
            <input
              type="text"
              name="cargo"
              id="cargo"
              placeholder="Cargo que ejerce"
              class="px-4 py-2 bg-black rounded-lg focus:outline-none placeholder:text-gray-500 text-white shadow-lg shadow-gray-700"
              required
            />
          </div>
        </div>

        <div class="flex flex-col sm:flex-row justify-center gap-4 w-full mt-6">
          <div class="flex flex-col gap-y-2 w-full sm:w-5/12">
            <label for="emailEmpresa" class="font-bold">Email empresa:</label>
            <input
              type="email"
              name="emailEmpresa"
              id="emailEmpresa"
              placeholder="enterprise@org.pe"
              autocomplete="off"
              oninvalid="setCustomValidity('Ingrese un email válido')"
              oninput="setCustomValidity('')"
              class="px-4 py-2 bg-black rounded-lg focus:outline-none placeholder:text-gray-500 text-white shadow-lg shadow-gray-700"
              required
            />
          </div>
          <div class="flex flex-col gap-y-2 w-full sm:w-5/12">
            <label for="tipoServicio" class="font-bold"
              >Tipo de servicio a solicitar:</label
            >
            <select
              id="tipoServicio"
              name="tipoServicio"
              class="p-2 bg-black rounded-lg focus:outline-none cursor-pointer text-white font-medium shadow-lg shadow-gray-700"
              required
            >
              <option selected value="">Elige un servicio:</option>
              <option value="Remodelacion Instalacion">
                Remodelacion de Instalaciones
              </option>
              <option value="Desarrollo de edificacion">
                Desarrollo de Proyecto de Edificacion
              </option>
              <option value="Construccion nuevas">
                Construcción de Instalaciones Nuevas
              </option>
              <option value="Mantenimiento e instalaciones">
                Mantenimiento de Edificios e Instalaciones
              </option>
              <option value="Diseño interior">Diseño de Interiores</option>
              <option value="Alquiler maquinaria">Alquiler Maquinaria</option>
              <option value="Movimiento de tierras">
                Movimiento de Tierras
              </option>
              <option value="Diseño de planta">
                Diseño de Planta Industrial
              </option>
              <option value="Construccion y manteimiento vial">
                Construcción y Mantenimiento Vial
              </option>
              <option value="Otros mas">Otros</option>
            </select>
          </div>
        </div>

        <div class="flex flex-col sm:flex-row justify-center gap-4 w-full mt-6">
          <div
            class="flex flex-col gap-y-2 w-full sm:w-5/12 relative text-white"
          >
            <label for="telefonoEmpresa" class="font-bold text-black"
              >Teléfono fijo: (Opcional)</label
            >
            <input
              type="text"
              placeholder="ej:332-7878"
              name="telefonoEmpresa"
              id="telefonoEmpresa"
              class="ps-[50px] py-2 bg-black rounded-lg focus:outline-none placeholder:text-gray-500 shadow-lg shadow-gray-700"
              pattern="[2-7][0-9]{6}"
              minlength="7"
              maxlength="7"
              oninvalid="setCustomValidity('Ingrese un número válido para Lima-Perú')"
              onkeypress="return valideKey(event);"
              oninput="setCustomValidity('')"
              autocomplete="off"
            />
            <span
              class="absolute pe-1 left-[7px] top-10 border-r-2 border-white font-bold"
              >(01)</span
            >
            <p
              id="alert_phone_empresa"
              class="hidden text-red-600 text-sm font-bold"
            ></p>
          </div>

          <div
            class="flex flex-col gap-y-2 w-full sm:w-5/12 relative text-white"
          >
            <label for="celularEmpresa" class="font-bold text-black"
              >Celular:</label
            >
            <input
              type="text"
              name="celularEmpresa"
              id="celularEmpresa"
              placeholder="ej:922545301"
              class="ps-[62px] py-2 bg-black rounded-lg focus:outline-none placeholder:text-gray-500 shadow-lg shadow-gray-700"
              autocomplete="off"
              pattern="[9][0-9]{8}"
              oninvalid="setCustomValidity('Ingrese un numero valido, debe ser de nueve digitos y valido para Lima-Perú')"
              onkeypress="return valideKey(event);"
              oninput="setCustomValidity('')"
              maxlength="9"
              minlength="9"
              required
            />
            <span
              class="absolute pe-1 left-[7px] top-10 border-r-2 border-white font-bold"
              >(+51)</span
            >
            <p
              id="alert_cel_empresa"
              class="hidden text-red-600 text-sm font-bold"
            ></p>
          </div>
        </div>
        <!-- Added 19/04/2024 -->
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
          <label for="mensajeEmpresa" class="font-bold ms-0 sm:ms-16"
            >Mensaje:
          </label>
          <textarea
            name="mensajeEmpresa"
            rows="4"
            id="mensajeEmpresa"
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
            name="checkEmpresa"
            id="checkEmpresa"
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

        <div class="w-4/5 mx-auto mt-11">
          <button
            type="submit"
            id="button_empresa"
            class="bg-[#E9A825] w-full py-3 rounded-lg border border-gray-800 hover:bg-yellow-700 hover:text-white text-lg transition-colors duration-500 font-bold shadow-lg shadow-yellow-800 flex items-center justify-center gap-x-2"
          >
            <div
              id="loading_empresa"
              class="hidden border-t-transparent w-5 h-5 border-2 border-black rounded-full animate-spin"
            ></div>
            <span
              class="spinner-border spinner-border-sm"
              id="spinnerEmpresa"
              role="status"
              aria-hidden="true"
              style="
                width: 1.4rem;
                height: 1.4rem;
                margin-right: 8px;
                display: none;
              "
            ></span>
            <span id="text_empresa">Enviar</span>
          </button>
        </div>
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
        style="background-image: url('{{ asset('images/bg_contact.jpg') }} ')"
      ></div>
    </div>
  </div>
</main>
