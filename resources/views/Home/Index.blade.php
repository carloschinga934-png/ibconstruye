
<main>
    <!-- Hero section   -->
    <section id="slider" class="bg-cover bg-center transition-all duration-1000" style="background-image: url('{{ asset('/slider_images/banner7.jpg') }}')">
        <div class="backdrop-filter backdrop-blur-sm h-screen flex bg-black/40 items-center justify-center">
            <div class="container flex flex-col justify-center items-center">
                <div class="w-11/12 sm:w-2/3 mb-5 sm:mb-10">
                    <h1 class="text-2xl sm:text-3xl md:text-5xl xl:text-6xl 2xl:text-7xl text-center text-[#D1DFFA] font-black leading-7 md:leading-10">
                        Soluciones en
                        <span class="text-[#E9A825]">desarrollo e infraestructura</span> al alcance de ti.
                    </h1>
                    <p class="mt-5 sm:mt-10 text-white font-bold text-center text-sm sm:text-lg">
                        Contamos con especialistas para brindarte una asesoría profesional; estos son arquitectos, ingenieros y técnicos altamente capacitados.
                    </p>
                </div>
                <div class="flex flex-row justify-center items-center text-white">
                    <a href="#nosotros"><button
                        class="focus:outline-none bg-black shadow-lg shadow-gray-950 rounded-lg transition-colors duration-500 ease-in-out hover:bg-gray-900 lg:text-xl lg:font-bold px-4 sm:px-10 border-none py-2 sm:py-4 text-sm">
                        <i class="bi bi-arrow-down me-1"></i>Ver más</button>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Nosotros -->
    <section id="nosotros" class="bg-white text-black py-12">
        <div class="h-full flex flex-col xl:flex-row justify-center items-center gap-12">
            <div class="flex flex-col justify-evenly gap-10 pt-2 xl:pt-24 xl:py-20 items-center h-full w-full xl:w-3/6 px-8 sm:px-16 md:px-20 xl:px-24">
                <h2 class="text-[#E9A825] self-start font-extrabold text-2xl sm:text-3xl border-b-4 border-[#E9A825] pb-2 ">Acerca de nosotros</h2>
                <p class="text-justify md:text-md 2xl:text-lg font-semibold">
                    Esta unidad cuenta con más de 15 años desarrollando infraestructura en el país a través de la actuación en diversos campos de la economía.
                    El servicio se orienta a la ingeniería, construcción y gerenciamiento de proyectos en los sectores de Transportes, Edificaciones Urbanas, Educación, Salud, Comercio e Industria, Energía y Saneamiento, y Agua Potable.
                    Adicionalmente, se asesora en la gestión de proyectos mediante la modalidad de trabajo en Obras por Impuestos entre el sector privado y público. Bajo esta modalidad, según la ley Nº 29230, la empresa privada financia y ejecuta proyectos públicos, para luego, con cargo a su impuesto a la renta de 3ra categoría, recuperar el monto total de la inversión.
                    <div class="flex flex-row justify-center items-center gap-12 w-full py-2 xl:py-0 ">
                        <figure>
                            <img src="{{ asset('/images/alquiler_maquinaria.jpg') }}" 
                                class="w-48 h-28 sm:w-60 sm:h-32 xl:w-72 xl:h-32 2xl:w-80 2xl:h-44 rounded-2xl shadow-lg shadow-yellow-800"
                                alt="img maquinaria" />
                        </figure>
                        <figure>
                            <img src="{{ asset('/images/img_obra.jpg') }}"
                                class="w-48 h-28 sm:w-60  sm:h-32 xl:w-72 xl:h-32 2xl:w-80 2xl:h-44 rounded-2xl shadow-lg shadow-yellow-800"
                                alt="img maquinaria" />
                        </figure>
                    </div>
                </div>

                <div class="w-full py-2 sm:py-20 xl:w-3/6 flex items-center justify-center xl:px-12">
                <figure class="relative px-6 sm:px-0">
                    <div class="hidden md:block absolute bg-transparent -top-8 -left-6 w-44 xl:w-56 h-24 xl:h-32 rounded-xl border-l-8 border-t-8 border-[#E9A825]"></div>
                    <img class="xl:w-full h-60 sm:h-80 xl:h-full rounded-xl shadow-lg shadow-yellow-800"
                        src="{{ asset('/images/img_ingenieros.jpg') }}" alt="people discussing on board" />
                    <div class="hidden md:block absolute bg-transparent -bottom-8 -right-6 w-44 xl:w-56 h-24 xl:h-32 rounded-xl border-r-8 border-b-8 border-[#E9A825]"></div>
                </figure>
            </div>
        </div>
    </section>
    <hr class="bg-yellow-300 border-2 border-yellow-500 mt-2 mb-12" />

    <!-- Que nos diferencia -->
    <!-- Políticas de trabajo -->
    <section>
        <div class="text-center w-full mb-12 sm:mb-20">
            <h2 class="text-3xl sm:text-5xl font-extrabold title-font mb-2 text select-none">¿Qué nos diferencia?</h2>
        </div>
        <div class="container pb-12 px-5 pt-4 sm:pt-8 md:pt-10 xl:pt-16 mx-auto text-white bg-[#E8A217] rounded-lg">
            <div class="relative">
                <h3 class="text-lg sm:text-3xl border-b-4 border-white font-bold pb-2 mb-8">Políticas de trabajo</h3>
                <img src="{{ asset('/images/mezcladora.png') }}" class="absolute bottom-0 right-0 h-20 sm:h-28 md:h-36 lg:h-44 xl:h-60 hover:scale-110 duration-500" alt="mezcladora">
            </div>
            <div class="flex flex-wrap -m-4 text-white mt-10">
                <div class="md:w-1/2 xl:w-1/3 p-4">
                    <div class="bg-gray-950 py-3 px-4 rounded-lg cursor-pointer h-40">
                        <div
                            class="w-10 h-10 flex justify-center items-center rounded-full bg-gray-800 text-yellow-400 mb-1">
                            <i class="bi bi-check2-all w-6 h-6 text-center"></i>
                        </div>
                        <p class="leading-relaxed text-sm text-justify">
                            Mejorar continuamente el desempeño ambiental dentro de las actividades, productos y servicios relacionados con nuestras operaciones.
                        </p>
                    </div>
                </div>
                <div class="xl:w-1/3 md:w-1/2 p-4">
                    <div class="bg-gray-950 py-3 px-4 rounded-lg h-40 border border-white">
                        <div class="w-10 h-10 inline-flex items-center justify-center rounded-full bg-gray-800 text-yellow-400 mb-1">
                            <i class="bi bi-person-gear w-6 h-6 text-center"></i>
                        </div>
                        <p class="leading-relaxed text-sm text-justify">
                            Liderar actividades de consultoría, ingeniería y gestión ambiental, así como la especialización en actividades profesionales de conservación de la naturaleza.
                        </p>
                    </div>
                </div>
                <div class="xl:w-1/3 md:w-1/2 p-4">
                    <div class="bg-gray-950 py-3 px-4 rounded-lg h-40 tracking-tight border border-white">
                        <div class="w-10 h-10 inline-flex items-center justify-center rounded-full bg-gray-800 text-yellow-400 mb-1">
                            <i class="bi bi-cloud-sun-fill w-6 h-6 text-center"></i>
                        </div>
                        <p class="leading-relaxed text-sm text-justify">
                            Promover la mejora del desempeño ambiental de nuestros proveedores, contratistas, clientes, empleados y socios en la medida en que podamos participar, sin afectar la competitividad de nuestras propuestas.
                        </p>
                    </div>
                </div>
                <div class="xl:w-1/3 w-full md:w-1/2 p-4">
                    <div class="bg-gray-950 py-3 px-4 rounded-lg h-40 border border-white">
                        <div class="w-10 h-10 inline-flex items-center justify-center rounded-full bg-gray-800 text-yellow-400 mb-1">
                            <i class="bi bi-people-fill w-6 h-6 text-center"></i>
                        </div>
                        <p class="leading-relaxed text-sm">Llevar a cabo nuestras actividades con un compromiso de responsabilidad social.</p>
                    </div>
                </div>
                <div class="xl:w-1/3 md:w-1/2 p-4">
                    <div class="bg-gray-950 py-3 px-4 rounded-lg h-40 tracking-tight border border-white">
                        <div class="w-10 h-10 inline-flex items-center justify-center rounded-full bg-gray-800 text-yellow-400 mb-1">
                            <i class="bi bi-shield-fill-exclamation w-6 h-6 text-center"></i>
                        </div>
                        <p class="leading-relaxed text-sm text-justify">
                            Asegurar el cumplimiento de las normas, reglamentos y otras obligaciones aplicables en materia de protección ambiental, manteniendo el delicado equilibrio entre producción económica y protección ambiental.
                        </p>
                    </div>
                </div>
                <div class="xl:w-1/3 md:w-1/2 p-4">
                    <div class="bg-gray-950 py-3 px-4 rounded-lg h-40 tracking-tight border border-white">
                        <div class="w-10 h-10 inline-flex items-center justify-center rounded-full bg-gray-800 text-yellow-400 mb-1">
                            <i class="bi bi-person-workspace w-6 h-6 text-center"></i>
                        </div>
                        <p class="leading-relaxed text-sm">Ejecutar programas de prevención de la contaminación, estar preparados para minimizar los impactos negativos al ambiente en caso de accidentes y ser responsables de la remediación de los daños causados por los mismos.</p>
                    </div>
                </div>

                <div class="xl:w-1/3 md:w-1/2 p-4">
                    <div class="bg-gray-950 py-3 px-4 rounded-lg h-40 border border-white">
                        <div class="w-10 h-10 inline-flex items-center justify-center rounded-full bg-gray-800 text-yellow-400 mb-1">
                            <i class="bi bi-star-fill w-6 h-6 text-center"></i>
                        </div>
                        <p class="leading-relaxed text-base">Ser más eficientes en el uso de recursos naturales y energía, así como minimizar la generación de desechos y emisiones.</p>
                    </div>
                </div>

                <div class="xl:w-1/3 md:w-1/2 p-4">
                    <div class="bg-gray-950 py-3 px-4 rounded-lg h-40 tracking-tight border border-white">
                        <div class="w-10 h-10 inline-flex items-center justify-center rounded-full bg-gray-800 text-yellow-400 mb-1">
                            <i class="bi bi-heart-pulse w-6 h-6 text-center"></i>
                        </div>
                        <p class="leading-relaxed text-base text-justify">
                            Evitar que nuestras operaciones tengan un impacto negativo sobre la salud y seguridad de los empleados, la comunidad y los ecosistemas dentro de nuestro alcance.
                        </p>
                    </div>
                </div>
    
                <div class="xl:w-1/3 md:w-1/2 p-4">
                    <div class="bg-gray-950 py-3 px-4 rounded-lg h-40 border border-white">
                        <div class="w-10 h-10 inline-flex items-center justify-center rounded-full bg-gray-800 text-yellow-400 mb-1">
                            <i class="bi bi-info-circle-fill w-6 h-6 text-center"></i>
                        </div>
                        <p class="leading-relaxed text-base">Mantener una comunicación abierta sobre temas relacionados con el cuidado del ambiente.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Compromisos -->
    <section>
        <div class="container px-5 pt-16 pb-10 mx-auto text-white bg-black mt-20 sm:mt-36 rounded-lg">
            <div class="relative">
                <h3 class="text-xl md:text-2xl lg:text-3xl border-b-4 border-[#E8A217] font-extrabold pb-4 mb-8 text-right text-[#E8A217]">Logramos nuestros compromisos</h3>
                <img src="{{ asset('/images/excavadora.png') }}" class="absolute left-44 bottom-8 sm:bottom-0 sm:left-0 h-44 sm:h-48 md:h-56 lg:h-60 xl:h-72 hover:scale-110 duration-500"
                    alt="excavadora" />
            </div>
            <div
                class="flex items-center w-[90%] mx-auto justify-around flex-col gap-y-8 sm:flex-row border-b py-5 mb-2 border-[#E8A217]">
                <figure>
                    <img src="{{ asset('/svg/reglamento.svg') }}" class="h-20 w-20 sm:mr-28 rounded-full hover:scale-150 duration-500" alt="Reglamento" />
                </figure>
                <p class="font-semibold text-lg">Reglamento Interno y de Seguridad.</p>
            </div>
            <div class="flex items-center w-[90%] mx-auto justify-around flex-col-reverse gap-y-8 sm:flex-row border-b py-5 mb-2 border-[#E8A217]">
                <p class="font-semibold text-lg">Política de Prevención de Riesgos.</p>
                <figure>
                    <img src="{{ asset('/svg/politicas.svg') }}" class="h-20 w-20 sm:ml-28 rounded-full hover:scale-150 duration-500" alt="Politicas" />
                </figure>
            </div>
            <div class="flex items-center w-[90%] mx-auto justify-around flex-col gap-y-8 sm:flex-row border-b py-5 mb-2 border-[#E8A217]">
                <figure>
                    <img src="{{ asset('/svg/environment.svg') }}" class="h-20 w-20 sm:mr-64 rounded-full hover:scale-150 duration-500" alt="Ambiente" />
                </figure>
                <p class="font-semibold text-lg">Política Ambiental.</p>
            </div>
            <div class="flex items-center w-[90%] mx-auto justify-around flex-col-reverse gap-y-8 sm:flex-row border-b py-5 mb-2 border-[#E8A217]">
                <p class="font-semibold text-base">Estándares y Procedimientos de Trabajo para cada actividad.</p>
                <figure>
                    <img src="{{ asset('/svg/activity.svg') }}" class="h-20 w-20 sm:-ml-1 rounded-full hover:scale-150 duration-500" alt="Actividad" />
                </figure>
            </div>
        
            <div class="flex items-center w-[90%] mx-auto justify-around flex-col gap-y-8 sm:flex-row border-b sm:px-5 py-5 mb-2 border-[#E8A217]">
                <figure>
                    <img src="{{ asset('/svg/security.svg') }}" class="h-20 w-20 rounded-full hover:scale-150 duration-500" alt="Seguridad" />
                </figure>
                <p class="font-semibold sm:w-[34%] text-sm text-justify">
                    Cumplimos con todos los estándares de seguridad. Contamos con un Programa de Salud, Seguridad e Higiene Ambiental.
                    </p>
            </div>

            <div class="flex items-center w-[90%] mx-auto justify-around flex-col-reverse gap-y-8 sm:flex-row border-b py-5 mb-2 border-[#E8A217]">
                <p class="font-semibold sm:w-[34%] text-sm text-justify">Contamos con todos los equipos de protección personal y especial señalización que garanticen un doble aseguramiento (Productividad - Seguridad).</p>
                <figure>
                    <img src="{{ asset('/svg/equipment.svg') }}" class="h-20 w-20 sm:-ml-1 rounded-full hover:scale-150 duration-500" alt="Equipamiento" />
                </figure>
            </div>

            <div class="flex items-center w-[90%] mx-auto justify-around flex-col gap-y-8 sm:flex-row border-b sm:px-5 py-5 mb-2 border-[#E8A217]">
                <figure>
                    <img src="{{ asset('/svg/quality.svg') }}" class="h-20 w-20 rounded-full hover:scale-150 duration-500" alt="Calidad" />
                </figure>
                <p class="font-semibold sm:w-[34%] text-sm text-justify">Nuestros trabajos cuentan con un Control de Calidad minucioso que aseguran nuestro prestigio y nos mantiene vigentes.</p>
            </div>

            <div class="flex items-center w-[90%] mx-auto justify-around flex-col-reverse gap-y-8 sm:flex-row border-b py-5 mb-2 border-[#E8A217]">
                <p class="font-semibold sm:w-[34%] text-sm text-justify">Contamos con un apoyo logístico que responde con rapidez a nuestros requerimientos.</p>
                <figure>
                    <img src="{{ asset('/svg/logistic.svg') }}" class="h-20 w-20 sm:-ml-1 rounded-full hover:scale-150 duration-500" alt="Logistica" />
                </figure>
            </div>

            <div class="flex items-center w-[90%] mx-auto justify-around flex-col gap-y-8 sm:flex-row sm:px-5 py-5 mb-2">
                <figure>
                    <img src="{{ asset('/svg/soft-hadw.svg') }}" class="h-20 w-20 rounded-full hover:scale-150 duration-500" alt="Software and Hardware" />
                </figure>
                <p class="font-semibold sm:w-[34%] text-sm text-justify">Utilizamos todas las herramientas tecnológicas (Software, Comunicaciones, etc.) a nuestro alcance con la finalidad de brindar un servicio óptimo para cada uno de las unidades de Negocio de IBCORP y con ella para todos nuestros colaboradores</p>
            </div>
        </div>
    </section>
    <hr class="bg-yellow-300 border-2 border-yellow-500 mt-12" />

    <!-- Servicios -->
    <section id="servicios" class="text-white bg-gray-950 body-font min-h-screen my-12 py-12 relative">
        <h2 class="text-center font-extrabold text-3xl md:text-4xl lg:text-6xl pb-20 pt-4">Nuestros servicios</h2>
          <!--Buscador AJAX -->
        <div style="text-align: center; margin: 20px 0;">
    <input type="text" id="buscador-global" placeholder="Buscar proyectos, clientes o servicios..." style="width: 400px; padding: 10px; border-radius: 6px;">
    <div id="resultados-busqueda" style="background: #fff; border: 1px solid #ccc; width: 400px; margin: 0 auto; display: none; text-align: left; z-index: 1000; position: absolute;"></div>
</div>
        <figure class="absolute w-full flex justify-center md:justify-end top-28 md:top-4 right-0 md:right-8 xl:right-16 ">
            <img src="{{ asset('/images/servicio_absolute_1.jpg') }}" class="w-40 h-36 lg:w-52 lg:h-44 xl:w-60 xl:h-48 hover:scale-110 duration-500 " alt="">
        </figure>
        <div class="container px-5 py-8 mx-auto mt-20 md:mt-0">
            <div class="flex flex-wrap -m-4">
                <div class="p-4 w-full md:w-1/2 lg:w-1/3">
                    <div class="h-full border-r-2 border-b-2 border-[#E8A217] rounded-lg overflow-hidden shadow-xl shadow-[#E8A217]/40">
                        <img class="lg:h-48 md:h-36 w-full opacity-80 object-cover object-center"
                            src="{{ asset('/images/servicio_1.jpg') }}" alt="servicio 1">
                        <div class="p-6">
                            <h2 class="text-sm tracking-wide font-medium text-center mb-1">Mantenimiento y Remodelación</h2>
                            <p class="text-sm text-justify mb-3 mt-8">
                                Contamos con personal calificado para realizar labores de mantenimiento y remodelación en edificaciones industriales y corporativas, que por acción del tiempo, operación y uso, han sufrido algún tipo de desgaste.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="p-4 w-full md:w-1/2 lg:w-1/3 mt-8 md:mt-0">
                    <div class="h-full w-full border-r-2 border-b-2 border-l-2 border-[#E8A217] rounded-lg overflow-hidden shadow-xl shadow-[#E8A217]/40">
                        <img class="lg:h-48 md:h-36 w-full opacity-60 object-cover object-center"
                            src="{{ asset('/images/servicio_2.jpg') }}" alt="blog">
                        <div class="p-6">
                            <h2 class="text-sm tracking-wide font-medium text-center mb-1">Construcción</h2>
                            <p class="text-sm text-justify mb-3 mt-8">
                                Contamos con un experimentado equipo de ingenieros, arquitectos y técnicos ampliamente capacitados. Nos mantenemos a la vanguardia de la tecnología, llevando a cabo el desarrollo de proyectos conforme a las normas y reglamentos vigentes.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-4 w-full md:w-1/2 lg:w-1/3 mt-8 lg:mt-0">
                    <div class="h-full w-full border-b-2 border-l-2 border-[#E8A217] rounded-lg overflow-hidden shadow-xl shadow-[#E8A217]/40">
                        <img class="lg:h-48 md:h-36 w-full opacity-70 object-cover object-center"
                            src="{{ asset('/images/servicio_3.jpg') }}" alt="blog">
                        <div class="p-6">
                            <h2 class="text-sm tracking-wide font-medium text-center mb-1">Venta y Asesoría</h2>
                            <p class="text-sm text-justify mb-3 mt-8">
                                Nuestros asesores especializados en gerencia de proyectos y construcción han asistido a una amplia variedad de clientes en diversos proyectos, tanto domésticos como internacionales.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-4 w-full md:w-1/2 lg:w-1/3 mt-8">
                    <div class="h-full w-full border-r-2 border-b-2 border-[#E8A217] rounded-lg overflow-hidden shadow-xl shadow-[#E8A217]/40">
                        <img class="lg:h-48 md:h-36 w-full opacity-80 object-cover object-center"
                            src="{{ asset('/images/servicio_4.jpg') }}" alt="blog">
                        <div class="p-6">
                            <h2 class="text-sm tracking-wide font-medium text-center mb-1">Alquiler de Maquinaria</h2>
                            <p class="text-sm text-justify mb-3 mt-8">
                                Contamos con una amplia variedad de maquinarias nuevas y usadas que cumplen con los estándares de calidad internacionales de la industria.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-4 w-full md:w-1/2 lg:w-1/3 mt-8">
                    <div class="h-full w-full border-r-2 border-b-2 border-l-2 border-[#E8A217] rounded-lg overflow-hidden shadow-xl shadow-[#E8A217]/40">
                        <img class="lg:h-48 md:h-36 w-full opacity-70 object-cover object-center"
                            src="{{ asset('/images/servicio_5.jpg') }}" alt="blog">
                        <div class="p-6">
                            <h2 class="text-sm tracking-wide font-medium text-center mb-1">Gerenciamiento</h2>
                            <p class="text-sm text-justify mb-3 mt-8">
                                Contamos con la experiencia profesional para llevar a cabo proyectos desde su concepción hasta su finalización. Coordinamos cada una de las etapas para asegurar que el proyecto sea eficiente, optimizando tiempos y costos.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-4 w-full md:w-1/2 lg:w-1/3 mt-8">
                    <div class="h-full w-full border-b-2 border-l-2 border-[#E8A217] rounded-lg overflow-hidden shadow-xl shadow-[#E8A217]/40">
                        <img class="lg:h-48 md:h-36 w-full opacity-70 object-cover object-center"
                            src="{{ asset('/images/servicio_6.jpg') }}" alt="blog">
                        <div class="p-6">
                            <h2 class="text-sm tracking-wide font-medium text-center mb-1">Obras por Impuestos</h2>
                            <p class="text-sm text-justify mb-3 mt-8">
                                Mecanismo por el cual las empresas privadas adelantan el pago del impuesto a la renta para financiar y ejecutar de forma rápida y eficiente, proyectos de inversión pública que los gobiernos subnacionales y las entidades nacionales priorizan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <hr class="bg-yellow-300 border-2 border-yellow-500 my-12" />

    <!-- Contacto -->
    <!--
    <section id="contactanos" class="text-gray-400 relative min-h-max bg-cover bg-center flex justify-center items-center"
    style="background-image: url('{{ asset('/svg/Sprinkle.svg ') }}')">
    -->
    <section id="contactanos" class="text-black-400 min-h-max relative bg-cover bg-center flex flex-row">
        <div class="w-full lg:w-[54%] xl:w-[50%] 2xl:w-[48%] flex flex-col justify-center items-center px-3 py-28" style="background-image: url('{{ asset('/svg/bg_contacto.svg') }}')">
            <h1 class="text-black font-extrabold text-5xl sm:text-6xl mt-4">Contáctanos</h1>
            <p class="font-medium mt-10 text-center">
                Bienvenido a nuestra página de contacto, el lugar donde nos encantaría escucharte. ¿Tienes preguntas o comentarios? Estamos aquí para ayudarte.
                Completa el formulario a continuación y nos pondremos en contacto contigo lo antes posible
            </p>
            <div class="flex flex-col gap-y-2 w-4/5 my-8">
                <h2 class="text-center font-black text-2xl">Completa el formulario</h2>
            </div>
            <label for="tipoPersona" class="font-bold">Tipo de persona:</label>
            <div class="flex flex-col md:flex-row justify-center items-center">
                <div class="flex flex-col items-center gap-3 px-8 py-5 w-8 md:w-auto h-12 bg-[#E9A825] rounded-xl shadow-2xl shadow-yellow-900 border border-white hover:bg-black hover:text-white cursor-pointer hover:shadow-gray-950 transition-colors duration-500 text-black"
                    style=" margin-bottom: 40px; margin-top: 20px; margin-right: 10px;  font-weight: bold;">
                    <h1><a href="{{ route('contacto-personas') }}">PERSONA NATURAL</a></h1>
                </div>

                <div class="flex flex-col items-center gap-3 px-8 py-5 w-8 md:w-auto h-12 bg-[#E9A825] rounded-xl shadow-2xl shadow-yellow-900 border border-white hover:bg-black hover:text-white cursor-pointer hover:shadow-gray-950 transition-colors duration-500 text-black"
                    style="margin-bottom: 40px; margin-top: 20px;cmargin-left: 20px;     font-weight: bold;">
                    <h1><a href="{{ route('contacto-empresa') }}">EMPRESA</a></h1>
                </div>
            </div>
        </div>
        <!-- Image contact -->
        <div class="w-0 lg:w-[46%] xl:w-[50%] 2xl:w-[52%] overflow-hidden">
            <div class="relative w-full h-full -skew-x-12 ms-[158px] shadow-xl shadow-gray-950 overflow-hidden">
                <div class="absolute bg-cover bg-center skew-x-12 top-0 bottom-0 right-0 -left-[155px]"
                style="background-image: url('{{ asset('/images/bg_contact.jpg') }} ')"></div>
            </div>
        </div>
    </section
</main>
