@extends('layouts.app')

@section('title', 'NsSec Academy - Software, AI and Digital Solutions')

@section('content')
    <!-- Incluir el layout de modales -->
    @include('layouts.x-layout')

    <div class="home-page-content">
    <!-- Hero -->
    <section id="home-hero" class="home-hero relative overflow-hidden bg-[#03040b]">
        <div class="home-hero-art absolute inset-y-0 right-0" aria-hidden="true">
            <img
                src="{{ asset('background-images-pages/nssec-cybersecurity-hero.png') }}"
                alt=""
                class="h-full w-full object-cover object-right"
                fetchpriority="high"
                decoding="async"
            >
        </div>
        <div class="home-hero-shade absolute inset-0" aria-hidden="true"></div>
        <div class="relative z-10 mx-auto grid min-h-[470px] max-w-7xl items-center px-5 py-14 sm:px-8 lg:min-h-[560px] lg:grid-cols-2 lg:px-10">
            <div class="home-hero-copy max-w-2xl">
                <p class="home-eyebrow"><span></span> NSSEC ACADEMY <i>·</i> CHAOS COMPUTER CLUB</p>
                <h1 class="home-hero-title">NSSEC<span>//</span></h1>
                <h2>Hacking <i>·</i> Desarrollo <i>·</i> Tecnología</h2>
                <p class="home-hero-description">
                    Innovación, seguridad y conocimiento para un mundo digital más fuerte.
                </p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="#home-technologies" class="home-hero-primary">
                        <span class="material-icons" aria-hidden="true">terminal</span>
                        Explorar herramientas
                        <span class="material-icons" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="#contactFormModal" class="home-hero-secondary" data-contact-open aria-controls="contactFormModal">
                        <span class="material-icons" aria-hidden="true">send</span>
                        Contactar
                    </a>
                </div>
                <div class="home-hero-status">
                    <span><i></i> Tecnología con propósito</span>
                    <b aria-hidden="true">|</b>
                    <span>🇲🇽 México</span>
                    <b aria-hidden="true">|</b>
                    <span class="home-status-code"><span class="material-icons" aria-hidden="true">code</span> Aprender · Desarrollar · Proteger</span>
                </div>
            </div>
        </div>
        <a href="{{ route('contacto') }}"
           aria-label="Contactar a NsSec Academy"
           title="Contactar a NsSec Academy"
           class="floating fixed bottom-32 right-4 z-[70] flex h-16 w-16 items-center justify-center transition-transform hover:scale-110 sm:bottom-24 sm:right-6 sm:h-24 sm:w-24">
            <span class="absolute inset-1 rounded-full bg-violet-500/30 blur-xl" aria-hidden="true"></span>
            <img
                src="{{ asset('wallpaper-media/nssec-avatar.png') }}"
                alt="Avatar de NsSec Academy"
                class="relative h-full w-full object-contain drop-shadow-[0_0_18px_rgba(139,92,246,0.75)]"
                loading="lazy"
                decoding="async"
            >
        </a>
    </section>

    <!-- Áreas principales -->
    <section id="home-trust" class="home-focus-strip">
        <div class="home-focus-grid">
            <div class="home-focus-item"><span class="material-icons">security</span><div><strong>Ciberseguridad</strong><small>Protección y auditoría</small></div></div>
            <div class="home-focus-item"><span class="material-icons">code</span><div><strong>Desarrollo Web</strong><small>Software a medida</small></div></div>
            <div class="home-focus-item"><span class="material-icons">cloud</span><div><strong>Cloud &amp; DevOps</strong><small>Infraestructura digital</small></div></div>
            <div class="home-focus-item"><span class="material-icons">school</span><div><strong>Formación Técnica</strong><small>Aprendizaje aplicado</small></div></div>
        </div>
    </section>

    <!-- Servicios -->
    <section id="home-services" class="py-16 bg-[#0b0615]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8 sm:mb-12" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-white mb-3 sm:mb-4">
                    Áreas de Especialidad
                </h2>
                <p class="text-base sm:text-lg md:text-xl text-slate-300 max-w-2xl mx-auto">
                    Soluciones integrales para transformar tu negocio digital
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-3 gap-4 sm:gap-5 services-grid">
                <!-- Consultoría TI -->
                <div class="service-card-modern service-card-blue group relative overflow-hidden rounded-2xl p-8 cursor-pointer transform transition-all duration-700 hover:scale-105" data-aos="fade-up" data-aos-delay="100">
                    <!-- Efectos de fondo animados -->
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-600/20 via-cyan-500/10 to-purple-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>

                    <!-- Partículas flotantes -->
                    <div class="absolute top-4 right-4 w-2 h-2 bg-cyan-400 rounded-full opacity-60 animate-pulse"></div>
                    <div class="absolute bottom-8 left-6 w-1 h-1 bg-blue-400 rounded-full opacity-40 animate-ping"></div>

                    <div class="relative z-10 flex flex-col justify-between h-full">
                        <div>
                            <div class="mb-4 text-center">
                                <div class="flex justify-center mb-4">
                                    <div class="relative">
                                        <div class="absolute -inset-2 bg-gradient-to-tr from-blue-500 to-cyan-400 rounded-xl opacity-70 blur-sm group-hover:opacity-100 transition-opacity duration-500"></div>
                                        <div class="relative w-14 h-14 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-xl flex items-center justify-center transform group-hover:rotate-12 transition-transform duration-500">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8 text-white">
                                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <h3 class="text-2xl font-bold bg-gradient-to-r from-white to-cyan-200 bg-clip-text text-transparent group-hover:from-cyan-300 group-hover:to-blue-300 transition-all duration-500">Consultoría TI</h3>
                            </div>
                            <p class="text-slate-300 mb-6 group-hover:text-slate-200 transition-colors duration-500">Asesoramiento estratégico para optimizar tus procesos tecnológicos y maximizar el ROI de tus inversiones en TI.</p>
                        </div>
                        <div class="flex flex-col md:flex-row md:justify-between md:items-center space-y-4 md:space-y-0">
                            <a href="{{ route('servicios.consultoria-ti') }}" class="group/link relative overflow-hidden bg-gradient-to-r from-blue-500 to-cyan-500 text-white px-8 py-4 md:px-6 md:py-3 rounded-xl font-semibold text-lg md:text-base hover:from-blue-400 hover:to-cyan-400 transition-all duration-500 transform hover:scale-105 hover:shadow-lg hover:shadow-blue-500/25 w-full md:w-auto text-center md:text-left">
                                <span class="relative z-10">Explorar</span>
                                <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover/link:opacity-100 transition-opacity duration-300"></div>
                            </a>
                            <div class="flex space-x-1 justify-center md:justify-end">
                                <div class="w-2 h-2 bg-blue-400 rounded-full animate-pulse"></div>
                                <div class="w-2 h-2 bg-cyan-400 rounded-full animate-pulse" style="animation-delay: 0.2s"></div>
                                <div class="w-2 h-2 bg-blue-300 rounded-full animate-pulse" style="animation-delay: 0.4s"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ciberseguridad -->
                <div class="service-card-modern service-card-red group relative overflow-hidden rounded-2xl p-8 cursor-pointer transform transition-all duration-700 hover:scale-105" data-aos="fade-up" data-aos-delay="200">
                    <!-- Efectos de fondo animados -->
                    <div class="absolute inset-0 bg-gradient-to-br from-red-600/20 via-orange-500/10 to-yellow-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>

                    <!-- Partículas flotantes -->
                    <div class="absolute top-4 right-4 w-2 h-2 bg-red-400 rounded-full opacity-60 animate-pulse"></div>
                    <div class="absolute bottom-8 left-6 w-1 h-1 bg-orange-400 rounded-full opacity-40 animate-ping"></div>

                    <div class="relative z-10 flex flex-col justify-between h-full">
                        <div>
                            <div class="mb-4 text-center">
                                <div class="flex justify-center mb-4">
                                    <div class="relative">
                                        <div class="absolute -inset-2 bg-gradient-to-tr from-red-500 to-orange-400 rounded-xl opacity-70 blur-sm group-hover:opacity-100 transition-opacity duration-500"></div>
                                        <div class="relative w-14 h-14 bg-gradient-to-br from-red-500 to-orange-400 rounded-xl flex items-center justify-center transform group-hover:rotate-12 transition-transform duration-500">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8 text-white">
                                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <h3 class="text-2xl font-bold bg-gradient-to-r from-white to-red-200 bg-clip-text text-transparent group-hover:from-red-300 group-hover:to-orange-300 transition-all duration-500">Ciberseguridad</h3>
                            </div>
                            <p class="text-slate-300 mb-6 group-hover:text-slate-200 transition-colors duration-500">Protección integral de tus activos digitales con las últimas tecnologías y mejores prácticas de seguridad.</p>
                        </div>
                        <div class="flex flex-col md:flex-row md:justify-between md:items-center space-y-4 md:space-y-0">
                            <a href="{{ route('servicios.ciberseguridad') }}" class="group/link relative overflow-hidden bg-gradient-to-r from-red-500 to-orange-500 text-white px-8 py-4 md:px-6 md:py-3 rounded-xl font-semibold text-lg md:text-base hover:from-red-400 hover:to-orange-400 transition-all duration-500 transform hover:scale-105 hover:shadow-lg hover:shadow-red-500/25 w-full md:w-auto text-center md:text-left">
                                <span class="relative z-10">Explorar</span>
                                <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover/link:opacity-100 transition-opacity duration-300"></div>
                            </a>
                            <div class="flex space-x-1 justify-center md:justify-end">
                                <div class="w-2 h-2 bg-red-400 rounded-full animate-pulse"></div>
                                <div class="w-2 h-2 bg-orange-400 rounded-full animate-pulse" style="animation-delay: 0.2s"></div>
                                <div class="w-2 h-2 bg-yellow-400 rounded-full animate-pulse" style="animation-delay: 0.4s"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Auditorías -->
                <div class="service-card-modern service-card-green group relative overflow-hidden rounded-2xl p-8 cursor-pointer transform transition-all duration-700 hover:scale-105" data-aos="fade-up" data-aos-delay="300">
                    <!-- Efectos de fondo animados -->
                    <div class="absolute inset-0 bg-gradient-to-br from-green-600/20 via-emerald-500/10 to-teal-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>

                    <!-- Partículas flotantes -->
                    <div class="absolute top-4 right-4 w-2 h-2 bg-green-400 rounded-full opacity-60 animate-pulse"></div>
                    <div class="absolute bottom-8 left-6 w-1 h-1 bg-emerald-400 rounded-full opacity-40 animate-ping"></div>

                    <div class="relative z-10 flex flex-col justify-between h-full">
                        <div>
                            <div class="mb-4 text-center">
                                <div class="flex justify-center mb-4">
                                    <div class="relative">
                                        <div class="absolute -inset-2 bg-gradient-to-tr from-green-500 to-emerald-400 rounded-xl opacity-70 blur-sm group-hover:opacity-100 transition-opacity duration-500"></div>
                                        <div class="relative w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-400 rounded-xl flex items-center justify-center transform group-hover:rotate-12 transition-transform duration-500">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8 text-white">
                                                <path d="M9 11l3 3L22 4"></path>
                                                <path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <h3 class="text-2xl font-bold bg-gradient-to-r from-white to-green-200 bg-clip-text text-transparent group-hover:from-green-300 group-hover:to-emerald-300 transition-all duration-500">Auditorías</h3>
                            </div>
                            <p class="text-slate-300 mb-6 group-hover:text-slate-200 transition-colors duration-500">Evaluación exhaustiva de tus sistemas y procesos para identificar oportunidades de mejora y optimización.</p>
                        </div>
                        <div class="flex flex-col md:flex-row md:justify-between md:items-center space-y-4 md:space-y-0">
                            <a href="{{ route('servicios.auditorias') }}" class="group/link relative overflow-hidden bg-gradient-to-r from-green-500 to-emerald-500 text-white px-8 py-4 md:px-6 md:py-3 rounded-xl font-semibold text-lg md:text-base hover:from-green-400 hover:to-emerald-400 transition-all duration-500 transform hover:scale-105 hover:shadow-lg hover:shadow-green-500/25 w-full md:w-auto text-center md:text-left">
                                <span class="relative z-10">Explorar</span>
                                <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover/link:opacity-100 transition-opacity duration-300"></div>
                            </a>
                            <div class="flex space-x-1 justify-center md:justify-end">
                                <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                                <div class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse" style="animation-delay: 0.2s"></div>
                                <div class="w-2 h-2 bg-teal-400 rounded-full animate-pulse" style="animation-delay: 0.4s"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Soluciones SaaS -->
                <div class="service-card-modern service-card-purple group relative overflow-hidden rounded-2xl p-8 cursor-pointer transform transition-all duration-700 hover:scale-105" data-aos="fade-up" data-aos-delay="400">
                    <!-- Efectos de fondo animados -->
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-600/20 via-violet-500/10 to-indigo-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>

                    <!-- Partículas flotantes -->
                    <div class="absolute top-4 right-4 w-2 h-2 bg-purple-400 rounded-full opacity-60 animate-pulse"></div>
                    <div class="absolute bottom-8 left-6 w-1 h-1 bg-violet-400 rounded-full opacity-40 animate-ping"></div>

                    <div class="relative z-10 flex flex-col justify-between h-full">
                        <div>
                            <div class="mb-4 text-center">
                                <div class="flex justify-center mb-4">
                                    <div class="relative">
                                        <div class="absolute -inset-2 bg-gradient-to-tr from-purple-500 to-violet-400 rounded-xl opacity-70 blur-sm group-hover:opacity-100 transition-opacity duration-500"></div>
                                        <div class="relative w-14 h-14 bg-gradient-to-br from-purple-500 to-violet-400 rounded-xl flex items-center justify-center transform group-hover:rotate-12 transition-transform duration-500">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8 text-white">
                                                <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <h3 class="text-2xl font-bold bg-gradient-to-r from-white to-purple-200 bg-clip-text text-transparent group-hover:from-purple-300 group-hover:to-violet-300 transition-all duration-500">Soluciones SaaS</h3>
                            </div>
                            <p class="text-slate-300 mb-6 group-hover:text-slate-200 transition-colors duration-500">Desarrollo de aplicaciones en la nube escalables y rentables que se adaptan a las necesidades de tu negocio.</p>
                        </div>
                        <div class="flex flex-col md:flex-row md:justify-between md:items-center space-y-4 md:space-y-0">
                            <a href="{{ route('servicios.soluciones-saas') }}" class="group/link relative overflow-hidden bg-gradient-to-r from-purple-500 to-violet-500 text-white px-8 py-4 md:px-6 md:py-3 rounded-xl font-semibold text-lg md:text-base hover:from-purple-400 hover:to-violet-400 transition-all duration-500 transform hover:scale-105 hover:shadow-lg hover:shadow-purple-500/25 w-full md:w-auto text-center md:text-left">
                                <span class="relative z-10">Explorar</span>
                                <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover/link:opacity-100 transition-opacity duration-300"></div>
                            </a>
                            <div class="flex space-x-1 justify-center md:justify-end">
                                <div class="w-2 h-2 bg-purple-400 rounded-full animate-pulse"></div>
                                <div class="w-2 h-2 bg-violet-400 rounded-full animate-pulse" style="animation-delay: 0.2s"></div>
                                <div class="w-2 h-2 bg-indigo-400 rounded-full animate-pulse" style="animation-delay: 0.4s"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reingeniería -->
                <div class="service-card-modern service-card-orange group relative overflow-hidden rounded-2xl p-8 cursor-pointer transform transition-all duration-700 hover:scale-105" data-aos="fade-up" data-aos-delay="500">
                    <!-- Efectos de fondo animados -->
                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-600/20 via-amber-500/10 to-orange-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>

                    <!-- Partículas flotantes -->
                    <div class="absolute top-4 right-4 w-2 h-2 bg-yellow-400 rounded-full opacity-60 animate-pulse"></div>
                    <div class="absolute bottom-8 left-6 w-1 h-1 bg-amber-400 rounded-full opacity-40 animate-ping"></div>

                    <div class="relative z-10 flex flex-col justify-between h-full">
                        <div>
                            <div class="mb-4 text-center">
                                <div class="flex justify-center mb-4">
                                    <div class="relative">
                                        <div class="absolute -inset-2 bg-gradient-to-tr from-yellow-500 to-amber-400 rounded-xl opacity-70 blur-sm group-hover:opacity-100 transition-opacity duration-500"></div>
                                        <div class="relative w-14 h-14 bg-gradient-to-br from-yellow-500 to-amber-400 rounded-xl flex items-center justify-center transform group-hover:rotate-12 transition-transform duration-500">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8 text-white">
                                                <circle cx="12" cy="12" r="7"></circle>
                                                <circle cx="12" cy="12" r="3"></circle>
                                                <line x1="12" y1="1" x2="12" y2="3"></line>
                                                <line x1="12" y1="21" x2="12" y2="23"></line>
                                                <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                                                <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                                                <line x1="1" y1="12" x2="3" y2="12"></line>
                                                <line x1="21" y1="12" x2="23" y2="12"></line>
                                                <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                                                <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <h3 class="text-2xl font-bold bg-gradient-to-r from-white to-yellow-200 bg-clip-text text-transparent group-hover:from-yellow-300 group-hover:to-amber-300 transition-all duration-500">Reingeniería</h3>
                            </div>
                            <p class="text-slate-300 mb-6 group-hover:text-slate-200 transition-colors duration-500">Modernización y optimización de sistemas legacy para mejorar rendimiento, seguridad y mantenibilidad.</p>
                        </div>
                        <div class="flex flex-col md:flex-row md:justify-between md:items-center space-y-4 md:space-y-0">
                            <a href="{{ route('servicios.reingenieria') }}" class="group/link relative overflow-hidden bg-gradient-to-r from-yellow-500 to-amber-500 text-white px-8 py-4 md:px-6 md:py-3 rounded-xl font-semibold text-lg md:text-base hover:from-yellow-400 hover:to-amber-400 transition-all duration-500 transform hover:scale-105 hover:shadow-lg hover:shadow-yellow-500/25 w-full md:w-auto text-center md:text-left">
                                <span class="relative z-10">Explorar</span>
                                <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover/link:opacity-100 transition-opacity duration-300"></div>
                            </a>
                            <div class="flex space-x-1 justify-center md:justify-end">
                                <div class="w-2 h-2 bg-yellow-400 rounded-full animate-pulse"></div>
                                <div class="w-2 h-2 bg-amber-400 rounded-full animate-pulse" style="animation-delay: 0.2s"></div>
                                <div class="w-2 h-2 bg-orange-400 rounded-full animate-pulse" style="animation-delay: 0.4s"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Soluciones a Medida -->
                <div class="service-card-modern service-card-indigo group relative overflow-hidden rounded-2xl p-8 cursor-pointer transform transition-all duration-700 hover:scale-105" data-aos="fade-up" data-aos-delay="600">
                    <!-- Efectos de fondo animados -->
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/20 via-blue-500/10 to-cyan-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>

                    <!-- Partículas flotantes -->
                    <div class="absolute top-4 right-4 w-2 h-2 bg-indigo-400 rounded-full opacity-60 animate-pulse"></div>
                    <div class="absolute bottom-8 left-6 w-1 h-1 bg-blue-400 rounded-full opacity-40 animate-ping"></div>

                    <div class="relative z-10 flex flex-col justify-between h-full">
                        <div>
                            <div class="mb-4 text-center">
                                <div class="flex justify-center mb-4">
                                    <div class="relative">
                                        <div class="absolute -inset-2 bg-gradient-to-tr from-indigo-500 to-blue-400 rounded-xl opacity-70 blur-sm group-hover:opacity-100 transition-opacity duration-500"></div>
                                        <div class="relative w-14 h-14 bg-gradient-to-br from-indigo-500 to-blue-400 rounded-xl flex items-center justify-center transform group-hover:rotate-12 transition-transform duration-500">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8 text-white">
                                                <polyline points="16 18 22 12 16 6"></polyline>
                                                <polyline points="8 6 2 12 8 18"></polyline>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <h3 class="text-2xl font-bold bg-gradient-to-r from-white to-indigo-200 bg-clip-text text-transparent group-hover:from-indigo-300 group-hover:to-blue-300 transition-all duration-500">Soluciones a Medida</h3>
                            </div>
                            <p class="text-slate-300 mb-6 group-hover:text-slate-200 transition-colors duration-500">Desarrollo de software personalizado que se adapta perfectamente a los procesos únicos de tu organización.</p>
                        </div>
                        <div class="flex flex-col md:flex-row md:justify-between md:items-center space-y-4 md:space-y-0">
                            <a href="{{ route('servicios.soluciones-medida') }}" class="group/link relative overflow-hidden bg-gradient-to-r from-indigo-500 to-blue-500 text-white px-8 py-4 md:px-6 md:py-3 rounded-xl font-semibold text-lg md:text-base hover:from-indigo-400 hover:to-blue-400 transition-all duration-500 transform hover:scale-105 hover:shadow-lg hover:shadow-indigo-500/25 w-full md:w-auto text-center md:text-left">
                                <span class="relative z-10">Explorar</span>
                                <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover/link:opacity-100 transition-opacity duration-300"></div>
                            </a>
                            <div class="flex space-x-1 justify-center md:justify-end">
                                <div class="w-2 h-2 bg-indigo-400 rounded-full animate-pulse"></div>
                                <div class="w-2 h-2 bg-blue-400 rounded-full animate-pulse" style="animation-delay: 0.2s"></div>
                                <div class="w-2 h-2 bg-cyan-400 rounded-full animate-pulse" style="animation-delay: 0.4s"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Top-notch Technologies We Master -->
    <section id="home-technologies" class="py-16 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 relative overflow-hidden">
        <!-- Efectos de fondo -->
        <div class="absolute inset-0 opacity-30">
            <div class="absolute top-20 left-10 w-72 h-72 bg-cyan-500/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl animate-pulse delay-1000"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                    Nuestras <span class="text-cyan-400 gradient-text">Herramientas</span>
                </h2>
                <p class="text-xl text-slate-300 max-w-3xl mx-auto">
                    Tecnología de vanguardia para construir, proteger y mantener soluciones digitales.
                </p>
            </div>

            <!-- Filtros de categorías -->
            <div class="flex flex-wrap justify-center gap-4 mb-12" data-aos="fade-up" data-aos-delay="200">
                <button class="tech-filter-btn px-6 py-3 rounded-full bg-slate-700/50 text-slate-300 font-semibold transition-all duration-300 hover:bg-slate-600/50 hover:text-white hover:scale-105" data-category="all">
                    Todas
                </button>
                <button class="tech-filter-btn px-6 py-3 rounded-full bg-slate-700/50 text-slate-300 font-semibold transition-all duration-300 hover:bg-slate-600/50 hover:text-white hover:scale-105" data-category="ai-ml">
                    IA & ML
                </button>
                <button class="tech-filter-btn px-6 py-3 rounded-full bg-slate-700/50 text-slate-300 font-semibold transition-all duration-300 hover:bg-slate-600/50 hover:text-white hover:scale-105" data-category="development">
                    Desarrollo
                </button>
                <button class="tech-filter-btn px-6 py-3 rounded-full bg-slate-700/50 text-slate-300 font-semibold transition-all duration-300 hover:bg-slate-600/50 hover:text-white hover:scale-105" data-category="frameworks">
                    Frameworks
                </button>
                <button class="tech-filter-btn px-6 py-3 rounded-full bg-slate-700/50 text-slate-300 font-semibold transition-all duration-300 hover:bg-slate-600/50 hover:text-white hover:scale-105" data-category="security">
                    Seguridad & Testing
                </button>
                <button class="tech-filter-btn px-6 py-3 rounded-full bg-slate-700/50 text-slate-300 font-semibold transition-all duration-300 hover:bg-slate-600/50 hover:text-white hover:scale-105" data-category="mobile">
                    Mobile
                </button>
            </div>

            <!-- Grid de tecnologías -->
            <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-4 xl:grid-cols-6 gap-4 sm:gap-5" data-aos="fade-up" data-aos-delay="400">
                <!-- ========== IA & ML ========== -->
                <!-- GPT -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-green-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="ai-ml">
                    <div class="absolute inset-0 bg-gradient-to-br from-green-500/10 via-emerald-500/5 to-green-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold text-lg">GPT</span>
                            </div>
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-green-300 transition-colors duration-500">GPT</h3>
                    </div>
                </div>

                <!-- TensorFlow -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-orange-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="ai-ml">
                    <div class="absolute inset-0 bg-gradient-to-br from-orange-500/10 via-red-500/5 to-orange-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tensorflow/tensorflow-original.svg" alt="TensorFlow" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-orange-300 transition-colors duration-500">TensorFlow</h3>
                    </div>
                </div>

                <!-- PyTorch -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-red-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="ai-ml">
                    <div class="absolute inset-0 bg-gradient-to-br from-red-500/10 via-orange-500/5 to-red-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/pytorch/pytorch-original.svg" alt="PyTorch" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-red-300 transition-colors duration-500">PyTorch</h3>
                    </div>
                </div>

                <!-- Microsoft Azure ML -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-blue-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="ai-ml">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 via-cyan-500/5 to-blue-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/microsoft/microsoft-original.svg" alt="Azure ML" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-500">Azure ML</h3>
                    </div>
                </div>

                <!-- ========== DESARROLLO ========== -->
                <!-- JavaScript -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-yellow-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="development">
                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 via-orange-500/5 to-yellow-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" alt="JavaScript" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-yellow-300 transition-colors duration-500">JavaScript</h3>
                    </div>
                </div>

                <!-- C# -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-purple-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="development">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-500/10 via-indigo-500/5 to-purple-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/csharp/csharp-original.svg" alt="C#" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-purple-300 transition-colors duration-500">C#</h3>
                    </div>
                </div>

                <!-- Arduino -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-teal-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="development">
                    <div class="absolute inset-0 bg-gradient-to-br from-teal-500/10 via-cyan-500/5 to-teal-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/arduino/arduino-original.svg" alt="Arduino" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-teal-300 transition-colors duration-500">Arduino</h3>
                    </div>
                </div>

                <!-- PHP -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-purple-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="development">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-500/10 via-indigo-500/5 to-purple-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" alt="PHP" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-purple-300 transition-colors duration-500">PHP</h3>
                    </div>
                </div>

                <!-- TypeScript -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-blue-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="development">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 via-cyan-500/5 to-blue-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/typescript/typescript-original.svg" alt="TypeScript" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-500">TypeScript</h3>
                    </div>
                </div>

                <!-- Python -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-green-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="development">
                    <div class="absolute inset-0 bg-gradient-to-br from-green-500/10 via-emerald-500/5 to-green-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg" alt="Python" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-green-300 transition-colors duration-500">Python</h3>
                    </div>
                </div>

                <!-- Node.js -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-green-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="development">
                    <div class="absolute inset-0 bg-gradient-to-br from-green-500/10 via-emerald-500/5 to-green-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nodejs/nodejs-original.svg" alt="Node.js" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-green-300 transition-colors duration-500">Node.js</h3>
                    </div>
                </div>

                <!-- Laragon -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-red-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="development">
                    <div class="absolute inset-0 bg-gradient-to-br from-red-500/10 via-orange-500/5 to-red-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-orange-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold text-xs">LARAGON</span>
                            </div>
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-red-300 transition-colors duration-500">Laragon</h3>
                    </div>
                </div>

                <!-- ========== FRAMEWORKS ========== -->
                <!-- Vue.js -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-green-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="frameworks">
                    <div class="absolute inset-0 bg-gradient-to-br from-green-500/10 via-emerald-500/5 to-green-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vuejs/vuejs-original.svg" alt="Vue.js" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-green-300 transition-colors duration-500">Vue.js</h3>
                    </div>
                </div>

                <!-- React -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-blue-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="frameworks">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 via-cyan-500/5 to-blue-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/react/react-original.svg" alt="React" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-500">React</h3>
                    </div>
                </div>

                <!-- Laravel -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-red-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="frameworks">
                    <div class="absolute inset-0 bg-gradient-to-br from-red-500/10 via-orange-500/5 to-red-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg" alt="Laravel" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-red-300 transition-colors duration-500">Laravel</h3>
                    </div>
                </div>

                <!-- Django -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-green-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="frameworks">
                    <div class="absolute inset-0 bg-gradient-to-br from-green-500/10 via-emerald-500/5 to-green-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/django/django-plain.svg" alt="Django" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-green-300 transition-colors duration-500">Django</h3>
                    </div>
                </div>

                <!-- FastAPI -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-teal-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="frameworks">
                    <div class="absolute inset-0 bg-gradient-to-br from-teal-500/10 via-cyan-500/5 to-teal-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <div class="w-10 h-10 bg-gradient-to-br from-teal-500 to-cyan-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold text-xs">FAST</span>
                            </div>
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-teal-300 transition-colors duration-500">FastAPI</h3>
                    </div>
                </div>

                <!-- Next.js -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-gray-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="frameworks">
                    <div class="absolute inset-0 bg-gradient-to-br from-gray-500/10 via-slate-500/5 to-gray-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nextjs/nextjs-original.svg" alt="Next.js" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-gray-300 transition-colors duration-500">Next.js</h3>
                    </div>
                </div>

                <!-- Express.js -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-green-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="frameworks">
                    <div class="absolute inset-0 bg-gradient-to-br from-green-500/10 via-emerald-500/5 to-green-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/express/express-original.svg" alt="Express.js" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-green-300 transition-colors duration-500">Express.js</h3>
                    </div>
                </div>

                <!-- .NET Core -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-purple-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="frameworks">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-500/10 via-indigo-500/5 to-purple-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/dotnetcore/dotnetcore-original.svg" alt=".NET Core" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-purple-300 transition-colors duration-500">.NET Core</h3>
                    </div>
                </div>

                <!-- ========== SEGURIDAD & TESTING ========== -->
                <!-- OWASP ZAP -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-red-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="security">
                    <div class="absolute inset-0 bg-gradient-to-br from-red-500/10 via-orange-500/5 to-red-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="{{ asset('tecnologies-home/security-icons/owaszap.png') }}" alt="OWASP ZAP" class="w-10 h-10 transition-transform duration-500 group-hover:rotate-12">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-red-300 transition-colors duration-500">OWASP ZAP</h3>
                    </div>
                </div>

                <!-- Burp Suite -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-red-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="security">
                    <div class="absolute inset-0 bg-gradient-to-br from-red-500/10 via-orange-500/5 to-red-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="{{ asset('tecnologies-home/security-icons/burpsuite.png') }}" alt="Burp Suite" class="w-10 h-10 transition-transform duration-500 group-hover:rotate-12">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-red-300 transition-colors duration-500">Burp Suite</h3>
                    </div>
                </div>

                <!-- SonarQube -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-blue-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="security">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 via-cyan-500/5 to-blue-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="{{ asset('tecnologies-home/security-icons/sonarcube.png') }}" alt="SonarQube" class="w-10 h-10 transition-transform duration-500 group-hover:rotate-12">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-500">SonarQube</h3>
                    </div>
                </div>

                <!-- Trivy -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-green-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="security">
                    <div class="absolute inset-0 bg-gradient-to-br from-green-500/10 via-emerald-500/5 to-green-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="{{ asset('tecnologies-home/security-icons/tryvi.png') }}" alt="Trivy" class="w-10 h-10 transition-transform duration-500 group-hover:rotate-12">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-green-300 transition-colors duration-500">Trivy</h3>
                    </div>
                </div>

                <!-- Cloudflare -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-orange-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="security">
                    <div class="absolute inset-0 bg-gradient-to-br from-orange-500/10 via-red-500/5 to-orange-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="{{ asset('tecnologies-home/security-icons/cloud.png') }}" alt="Cloudflare" class="w-10 h-10 transition-transform duration-500 group-hover:rotate-12">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-orange-300 transition-colors duration-500">Cloudflare</h3>
                    </div>
                </div>

                <!-- Metasploit -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-red-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="security">
                    <div class="absolute inset-0 bg-gradient-to-br from-red-500/10 via-orange-500/5 to-red-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="{{ asset('tecnologies-home/security-icons/metasploit.png') }}" alt="Metasploit" class="w-10 h-10 transition-transform duration-500 group-hover:rotate-12">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-red-300 transition-colors duration-500">Metasploit</h3>
                    </div>
                </div>

                <!-- ========== MOBILE ========== -->
                <!-- MAUI -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-blue-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="mobile">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 via-cyan-500/5 to-blue-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/microsoft/microsoft-original.svg" alt="MAUI" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-500">MAUI</h3>
                    </div>
                </div>

                <!-- React Native -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-blue-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="mobile">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 via-cyan-500/5 to-blue-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/react/react-original.svg" alt="React Native" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-blue-300 transition-colors duration-500">React Native</h3>
                    </div>
                </div>

                <!-- Kotlin -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-purple-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="mobile">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-500/10 via-indigo-500/5 to-purple-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/kotlin/kotlin-original.svg" alt="Kotlin" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-purple-300 transition-colors duration-500">Kotlin</h3>
                    </div>
                </div>

                <!-- Swift -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-orange-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="mobile">
                    <div class="absolute inset-0 bg-gradient-to-br from-orange-500/10 via-red-500/5 to-orange-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/swift/swift-original.svg" alt="Swift" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-orange-300 transition-colors duration-500">Swift</h3>
                    </div>
                </div>

                <!-- Java -->
                <div class="tech-card group relative overflow-hidden rounded-2xl p-6 cursor-pointer transform transition-all duration-700 hover:scale-110 hover:shadow-xl hover:shadow-red-500/25 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-sm border border-slate-700/50" data-category="mobile">
                    <div class="absolute inset-0 bg-gradient-to-br from-red-500/10 via-orange-500/5 to-red-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 mb-4 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg" alt="Java" class="w-10 h-10">
                        </div>
                        <h3 class="text-sm font-semibold text-white group-hover:text-red-300 transition-colors duration-500">Java</h3>
                    </div>
                </div>
            </div>

            <!-- Botón Ver más / Ver menos tecnologías (controlado por filtro) -->
            <div class="text-center mt-12" data-aos="fade-up" data-aos-delay="600">
                <button id="tech-toggle-btn" class="hidden group relative overflow-hidden bg-gradient-to-r from-cyan-500 via-blue-600 to-purple-600 text-white px-8 py-4 rounded-xl font-semibold text-lg shadow-lg hover:shadow-xl hover:shadow-cyan-500/25 transition-all duration-500 transform hover:scale-105 inline-flex items-center">
                    <!-- Efectos de fondo animados -->
                    <div class="absolute inset-0 bg-gradient-to-r from-cyan-400 via-blue-500 to-purple-500 opacity-0 group-hover:opacity-100 transition-opacity duration-700 animate-pulse"></div>
                    <div class="absolute inset-0 bg-gradient-to-45 from-transparent via-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 animate-shimmer"></div>

                    <!-- Partículas de neón -->
                    <div class="absolute top-2 left-4 w-1 h-1 bg-cyan-300 rounded-full opacity-0 group-hover:opacity-100 animate-ping" style="animation-delay: 0.1s"></div>
                    <div class="absolute bottom-3 right-6 w-1 h-1 bg-blue-300 rounded-full opacity-0 group-hover:opacity-100 animate-ping" style="animation-delay: 0.3s"></div>
                    <div class="absolute top-1/2 right-4 w-1 h-1 bg-purple-300 rounded-full opacity-0 group-hover:opacity-100 animate-ping" style="animation-delay: 0.5s"></div>

                    <span class="material-icons mr-3 text-2xl group-hover:rotate-12 transition-transform duration-500 relative z-10 group-hover:text-yellow-300">visibility</span>
                    <span id="tech-toggle-text" class="relative z-10 bg-gradient-to-r from-white to-cyan-100 bg-clip-text text-transparent group-hover:from-yellow-200 group-hover:to-white transition-all duration-500">Ver más</span>

                    <!-- Borde de neón -->
                    <div class="absolute inset-0 rounded-xl border-2 border-cyan-400/50 group-hover:border-cyan-300 group-hover:shadow-[0_0_20px_rgba(34,211,238,0.6)] transition-all duration-500"></div>
                </button>
            </div>
        </div>
    </section>

    <!-- Casos de Éxito - Carrusel Dinámico con Datos Reales -->
    @include('pages.components.casos-exito-carousel', ['casosExito' => $casosExito ?? []])

    <!-- Por qué NsSec -->
    <section id="home-why" class="home-why-section">
        <div class="home-why-grid">
            <div class="home-why-copy">
                <p class="home-eyebrow"><span></span> CONOCIMIENTO QUE PROTEGE</p>
                <h2>¿Por qué <span>NsSec?</span></h2>
                <p class="home-why-lead">
                    Unimos desarrollo, seguridad y formación para crear soluciones tecnológicas útiles y confiables.
                </p>
                <ul>
                    <li><span class="material-icons">check</span> Experiencia en software y ciberseguridad</li>
                    <li><span class="material-icons">check</span> Soluciones pensadas para cada proyecto</li>
                    <li><span class="material-icons">check</span> Formación práctica y conocimiento compartido</li>
                    <li><span class="material-icons">check</span> Tecnología con enfoque humano</li>
                </ul>
                <a href="{{ route('sobre-nosotros') }}" class="home-why-link">
                    Conocer más <span class="material-icons" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
            <div class="home-why-visual" aria-hidden="true">
                <span class="home-why-orbit home-why-orbit-one"></span>
                <span class="home-why-orbit home-why-orbit-two"></span>
                <span class="material-icons home-why-globe">public</span>
                <div class="home-why-badge">
                    <strong>NSSEC</strong>
                    <span>Global Technology Solutions</span>
                    <span class="material-icons">equalizer</span>
                </div>
            </div>
        </div>
        <div class="home-terminal" aria-label="Consola decorativa de NsSec Academy">
            <div class="home-terminal-head">
                <span><i></i><i></i><i></i></span>
                <strong>nssec@academy:~</strong>
                <span></span>
            </div>
            <div class="home-terminal-body">
                <p><b>[INFO]</b> Explorando nuevas ideas y tecnologías...</p>
                <p><b>[OK]</b> Desarrollo, seguridad y aprendizaje en un mismo lugar.</p>
                <p><b>[OK]</b> Construyendo un mundo digital más fuerte.</p>
                <p class="home-terminal-prompt">nssec@academy:~$ <i></i></p>
            </div>
            <span class="material-icons home-terminal-mark" aria-hidden="true">terminal</span>
        </div>
    </section>

    @php
        $portfolioProjects = [
            [
                'icon' => 'school',
                'title' => 'Sistema escolar académico',
                'description' => 'Plataforma para gestionar alumnos, docentes, horarios, calificaciones y procesos administrativos.',
                'tags' => ['Academic', 'School system', 'ERP'],
            ],
            [
                'icon' => 'menu_book',
                'title' => 'Sistema de cursos en Laravel',
                'description' => 'Plataforma para publicar cursos, módulos, seguimiento de progreso y accesos por perfiles.',
                'tags' => ['Laravel', 'Cursos', 'Learning'],
            ],
            [
                'icon' => 'monitor_heart',
                'title' => 'SOC de red team en Python + Flask + WebSockets',
                'description' => 'Panel de seguridad para monitoreo, alertas y eventos con visualización en tiempo real.',
                'tags' => ['Python', 'Flask', 'WebSockets'],
            ],
            [
                'icon' => 'hub',
                'title' => 'Backend robusto + APIs',
                'description' => 'Servicios REST/GraphQL, autenticación segura, integración con bases de datos y microservicios.',
                'tags' => ['Backend', 'APIs', 'Security'],
            ],
            [
                'icon' => 'dashboard_customize',
                'title' => 'Frontend + UI/UX',
                'description' => 'Interfaces modernas, experiencias claras, componentes reutilizables y diseño centrado en el usuario.',
                'tags' => ['Frontend', 'UI/UX', 'Design'],
            ],
            [
                'icon' => 'smartphone',
                'title' => 'Apps móviles',
                'description' => 'Aplicaciones móviles con lógica de negocio clara, gestión de datos, comunicación y experiencia nativa.',
                'tags' => ['Mobile', 'Android', 'Flutter'],
            ],
            [
                'icon' => 'layers',
                'title' => 'Flutter + ecosistemas modernos',
                'description' => 'Soluciones con Flutter, Laravel, Django y ERP para unificar frontend, backend y procesos de negocio.',
                'tags' => ['Flutter', 'Laravel', 'Django', 'ERP'],
            ],
            [
                'icon' => 'desktop_windows',
                'title' => 'Apps de escritorio',
                'description' => 'Herramientas locales para gestión, automatización, control de procesos y trabajo operativo.',
                'tags' => ['Desktop', 'Windows', 'Automation'],
            ],
            [
                'icon' => 'cloud',
                'title' => 'Cloud hosting & deployment',
                'description' => 'Infraestructura en la nube y despliegue de servicios con control, seguridad y entrega continua.',
                'tags' => ['Cloud', 'Hosting', 'DevOps'],
            ],
            [
                'icon' => 'security',
                'title' => 'Zgarbe (Zborker)',
                'description' => 'Herramienta SOC Red Team con componentes C2 para laboratorios y pruebas autorizadas en Windows, Linux y Android.',
                'tags' => ['C2 autorizado', 'Flask Web', 'Java', 'Android', 'Go', 'Python', 'WebSockets', 'Windows', 'Linux'],
            ],
            [
                'icon' => 'water_drop',
                'title' => 'Sistema de riego automatizado UPT',
                'description' => 'App Flutter y Dart para controlar hasta seis bombas o válvulas mediante ESP32 por Wi-Fi.',
                'tags' => ['Flutter', 'Dart', 'ESP32', 'HTTP / REST', 'JSON'],
            ],
            [
                'icon' => 'local_shipping',
                'title' => 'ZRouterGPS — logística conectada',
                'description' => 'Cliente Android nativo en Java para integrar operaciones logísticas mediante WebSockets y herramientas de administración de dispositivos.',
                'tags' => ['Android', 'Java', 'WebSockets', 'MDM'],
            ],
        ];
    @endphp

    <section id="home-portfolio" class="relative overflow-hidden py-16 sm:py-20">
        <div class="pointer-events-none absolute inset-0 opacity-40" aria-hidden="true">
            <div class="absolute -left-32 top-12 h-72 w-72 rounded-full bg-violet-700/20 blur-3xl"></div>
            <div class="absolute -right-32 bottom-0 h-80 w-80 rounded-full bg-cyan-700/10 blur-3xl"></div>
        </div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-9 flex flex-col gap-6 sm:mb-12 sm:flex-row sm:items-end sm:justify-between" data-aos="fade-up">
                <div class="max-w-3xl">
                    <p class="mb-3 font-mono text-xs font-semibold uppercase tracking-[0.28em] text-cyan-300">
                        06 // Portafolio
                    </p>
                    <h2 class="text-3xl font-bold leading-tight text-white sm:text-4xl md:text-5xl">
                        Tecnología aplicada a <span class="bg-gradient-to-r from-violet-300 to-cyan-300 bg-clip-text text-transparent">proyectos reales</span>
                    </h2>
                    <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">
                        Aplicaciones móviles, monitoreo, automatización e integración de sistemas para distintas necesidades.
                    </p>
                </div>
                <div class="inline-flex w-fit items-center gap-2 border border-violet-400/25 bg-slate-950/60 px-4 py-2 font-mono text-sm text-slate-300">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-cyan-300"></span>
                    {{ count($portfolioProjects) }} proyectos
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3" data-aos="fade-up" data-aos-delay="100">
                @foreach ($portfolioProjects as $index => $project)
                    <article class="home-portfolio-card group relative flex min-h-[300px] flex-col overflow-hidden border border-violet-400/20 bg-slate-950/65 p-5 shadow-lg shadow-black/20 transition duration-300 hover:-translate-y-1 hover:border-cyan-300/50 hover:shadow-violet-950/40 sm:p-6">
                        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-violet-400/70 to-transparent opacity-60 transition group-hover:via-cyan-300"></div>
                        <div class="mb-6 flex items-center justify-between">
                            <span class="font-mono text-xs tracking-wider text-slate-500">
                                {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }} DEV / {{ str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT) }}
                            </span>
                            <span class="material-icons grid h-10 w-10 place-items-center border border-violet-400/25 bg-violet-500/10 text-violet-200 transition group-hover:border-cyan-300/40 group-hover:bg-cyan-400/10 group-hover:text-cyan-200" aria-hidden="true">
                                {{ $project['icon'] }}
                            </span>
                        </div>
                        <h3 class="text-xl font-semibold leading-snug text-white transition group-hover:text-cyan-100">
                            {{ $project['title'] }}
                        </h3>
                        <p class="mt-3 flex-1 text-sm leading-relaxed text-slate-400">
                            {{ $project['description'] }}
                        </p>
                        <div class="mt-5 flex flex-wrap gap-2" aria-label="Tecnologías">
                            @foreach (array_slice($project['tags'], 0, 4) as $tag)
                                <span class="border border-slate-700/80 bg-slate-900/80 px-2.5 py-1 font-mono text-[11px] text-slate-300">{{ $tag }}</span>
                            @endforeach
                            @if (count($project['tags']) > 4)
                                <span class="border border-slate-700/80 bg-slate-900/80 px-2.5 py-1 font-mono text-[11px] text-cyan-200">+{{ count($project['tags']) - 4 }}</span>
                            @endif
                        </div>
                        <button
                            type="button"
                            class="mt-6 inline-flex w-fit items-center gap-2 border-b border-violet-400/40 pb-1 text-sm font-semibold text-violet-200 transition hover:border-cyan-300 hover:text-cyan-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-cyan-300"
                            data-portfolio-open
                            data-project-title="{{ $project['title'] }}"
                            data-project-description="{{ $project['description'] }}"
                            data-project-tags="{{ implode(' | ', $project['tags']) }}"
                            aria-haspopup="dialog"
                            aria-controls="portfolioProjectModal"
                        >
                            Ver proyecto
                            <span class="material-icons text-base transition-transform group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                        </button>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <div id="portfolioProjectModal" class="fixed inset-0 z-[120] hidden items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="portfolioProjectTitle" aria-describedby="portfolioProjectDescription" tabindex="-1">
        <div class="relative max-h-[90vh] w-full max-w-xl overflow-y-auto border border-violet-400/35 bg-[#080711] p-6 shadow-2xl shadow-violet-950/40 sm:p-8">
            <div class="mb-6 flex items-start justify-between gap-4">
                <p class="font-mono text-xs uppercase tracking-[0.24em] text-cyan-300">Detalle del proyecto</p>
                <button type="button" class="grid h-9 w-9 shrink-0 place-items-center border border-slate-700 text-slate-300 transition hover:border-cyan-300 hover:text-cyan-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-300" data-portfolio-close aria-label="Cerrar detalles">
                    <span class="material-icons" aria-hidden="true">close</span>
                </button>
            </div>
            <h3 id="portfolioProjectTitle" class="text-2xl font-bold text-white sm:text-3xl"></h3>
            <p id="portfolioProjectDescription" class="mt-4 leading-relaxed text-slate-300"></p>
            <div class="mt-6">
                <p class="mb-3 font-mono text-xs uppercase tracking-wider text-slate-500">Tecnologías</p>
                <div id="portfolioProjectTags" class="flex flex-wrap gap-2"></div>
            </div>
            <a href="{{ route('contacto') }}" class="mt-8 inline-flex items-center gap-2 bg-gradient-to-r from-violet-600 to-cyan-600 px-5 py-3 text-sm font-semibold text-white transition hover:from-violet-500 hover:to-cyan-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-300">
                Consultar un proyecto similar
                <span class="material-icons text-base" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </div>

    <section id="home-soc-dashboard" class="relative overflow-hidden py-16 sm:py-20">
        <div class="pointer-events-none absolute inset-0 opacity-40" aria-hidden="true">
            <div class="absolute left-1/6 top-0 h-72 w-72 rounded-full bg-cyan-700/10 blur-3xl"></div>
            <div class="absolute bottom-0 right-0 h-80 w-80 rounded-full bg-violet-700/15 blur-3xl"></div>
        </div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-8 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-3xl">
                    <p class="mb-3 font-mono text-xs font-semibold uppercase tracking-[0.28em] text-cyan-300">07 // SOC Red Team</p>
                    <h2 class="text-3xl font-bold leading-tight text-white sm:text-4xl md:text-5xl">
                        Centro de operaciones <span class="bg-gradient-to-r from-violet-300 to-cyan-300 bg-clip-text text-transparent">de laboratorio</span>
                    </h2>
                    <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">
                        Radar 3D y métricas en vivo con telemetría sintética para mostrar una experiencia de monitoreo en pruebas autorizadas.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2 font-mono text-[11px] uppercase tracking-wider">
                    <span class="inline-flex items-center gap-2 border border-emerald-400/30 bg-emerald-400/5 px-3 py-2 text-emerald-200">
                        <span class="soc-live-indicator" aria-hidden="true"></span>
                        Simulación activa
                    </span>
                    <span class="border border-violet-400/25 bg-slate-950/60 px-3 py-2 text-violet-200">Sin conexión a objetivos</span>
                </div>
            </div>

            <div class="mb-5 grid grid-cols-2 gap-3 xl:grid-cols-4">
                <article class="border border-violet-400/20 bg-slate-950/70 p-4 sm:p-5">
                    <p class="font-mono text-[10px] uppercase tracking-widest text-slate-500">Eventos simulados</p>
                    <div class="mt-3 flex items-end justify-between gap-2">
                        <strong class="font-mono text-2xl text-white sm:text-3xl" data-soc-event-count>128</strong>
                        <span class="material-icons text-cyan-300" aria-hidden="true">monitoring</span>
                    </div>
                </article>
                <article class="border border-violet-400/20 bg-slate-950/70 p-4 sm:p-5">
                    <p class="font-mono text-[10px] uppercase tracking-widest text-slate-500">Activos de laboratorio</p>
                    <div class="mt-3 flex items-end justify-between gap-2">
                        <strong class="font-mono text-2xl text-white sm:text-3xl">06</strong>
                        <span class="material-icons text-violet-300" aria-hidden="true">devices</span>
                    </div>
                </article>
                <article class="border border-violet-400/20 bg-slate-950/70 p-4 sm:p-5">
                    <p class="font-mono text-[10px] uppercase tracking-widest text-slate-500">Alertas revisadas</p>
                    <div class="mt-3 flex items-end justify-between gap-2">
                        <strong class="font-mono text-2xl text-white sm:text-3xl" data-soc-alert-count>03</strong>
                        <span class="material-icons text-amber-300" aria-hidden="true">rule</span>
                    </div>
                </article>
                <article class="border border-violet-400/20 bg-slate-950/70 p-4 sm:p-5">
                    <p class="font-mono text-[10px] uppercase tracking-widest text-slate-500">Cobertura de detección</p>
                    <div class="mt-3 flex items-end justify-between gap-2">
                        <strong class="font-mono text-2xl text-white sm:text-3xl">94<span class="text-base text-cyan-300">%</span></strong>
                        <span class="material-icons text-emerald-300" aria-hidden="true">verified_user</span>
                    </div>
                </article>
            </div>

            <div class="grid gap-5 xl:grid-cols-12">
                <article class="border border-violet-400/25 bg-slate-950/75 p-4 sm:p-6 xl:col-span-7">
                    <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-slate-500">Vista de sensores</p>
                            <h3 class="mt-1 text-lg font-semibold text-white">Radar 3D · Zona de laboratorio</h3>
                        </div>
                        <span class="border border-cyan-300/20 bg-cyan-400/5 px-2.5 py-1 font-mono text-[10px] text-cyan-200">DATOS DE DEMO</span>
                    </div>
                    <div class="soc-radar-stage" role="img" aria-label="Radar tridimensional decorativo con puntos de telemetría sintética">
                        <div class="soc-radar-coordinate soc-radar-coordinate-top">LAB-NODE-01</div>
                        <div class="soc-radar-plane" aria-hidden="true">
                            <span class="soc-radar-blip soc-radar-blip-one"></span>
                            <span class="soc-radar-blip soc-radar-blip-two"></span>
                            <span class="soc-radar-blip soc-radar-blip-three"></span>
                            <span class="soc-radar-blip soc-radar-blip-four"></span>
                        </div>
                        <div class="soc-radar-coordinate soc-radar-coordinate-bottom">SIN TRÁFICO EXTERNO · {{ now()->format('H:i:s') }}</div>
                    </div>
                    <div class="mt-3 flex flex-wrap gap-x-5 gap-y-2 font-mono text-[10px] text-slate-400">
                        <span class="inline-flex items-center gap-2"><i class="h-2 w-2 rounded-full bg-cyan-300"></i>Telemetría</span>
                        <span class="inline-flex items-center gap-2"><i class="h-2 w-2 rounded-full bg-violet-300"></i>Observación</span>
                        <span class="inline-flex items-center gap-2"><i class="h-2 w-2 rounded-full bg-amber-300"></i>Evento sintético</span>
                    </div>
                </article>

                <article class="border border-violet-400/25 bg-slate-950/75 p-4 sm:p-6 xl:col-span-5">
                    <div class="mb-4 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-slate-500">Flujo de actividad</p>
                            <h3 class="mt-1 text-lg font-semibold text-white">Eventos recientes</h3>
                        </div>
                        <span class="soc-live-indicator" aria-label="Actualización simulada activa"></span>
                    </div>
                    <ol class="divide-y divide-slate-800/80" data-soc-live-feed aria-label="Feed de eventos simulados">
                        <li class="flex gap-3 py-4">
                            <span class="material-icons mt-0.5 text-sm text-cyan-300" aria-hidden="true">sensors</span>
                            <div class="min-w-0 flex-1">
                                <div class="flex justify-between gap-3">
                                    <strong class="text-sm font-medium text-slate-200" data-soc-feed-title>Señal de telemetría recibida</strong>
                                    <time class="shrink-0 font-mono text-[10px] text-slate-500" data-soc-time></time>
                                </div>
                                <p class="mt-1 text-xs text-slate-500" data-soc-feed-detail>Evento de demostración · LAB-NODE-01</p>
                            </div>
                        </li>
                        <li class="flex gap-3 py-4">
                            <span class="material-icons mt-0.5 text-sm text-violet-300" aria-hidden="true">fact_check</span>
                            <div class="min-w-0 flex-1">
                                <div class="flex justify-between gap-3">
                                    <strong class="text-sm font-medium text-slate-200">Regla de detección validada</strong>
                                    <time class="shrink-0 font-mono text-[10px] text-slate-500" data-soc-time></time>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">Práctica controlada · regla DEMO-03</p>
                            </div>
                        </li>
                        <li class="flex gap-3 py-4">
                            <span class="material-icons mt-0.5 text-sm text-amber-300" aria-hidden="true">radar</span>
                            <div class="min-w-0 flex-1">
                                <div class="flex justify-between gap-3">
                                    <strong class="text-sm font-medium text-slate-200">Indicador agregado a la simulación</strong>
                                    <time class="shrink-0 font-mono text-[10px] text-slate-500" data-soc-time></time>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">Sin datos de sistemas externos</p>
                            </div>
                        </li>
                    </ol>
                    <div class="mt-2 border-t border-slate-800 pt-4 font-mono text-[10px] uppercase tracking-widest text-emerald-300">
                        <span class="soc-live-indicator mr-2 inline-block"></span>Feed de demostración en vivo
                    </div>
                </article>
            </div>

            <div class="mt-5 grid gap-5 lg:grid-cols-2">
                <article class="border border-violet-400/25 bg-slate-950/75 p-4 sm:p-6">
                    <div class="mb-3 flex items-start justify-between gap-3">
                        <div>
                            <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-slate-500">Telemetría sintética</p>
                            <h3 class="mt-1 text-base font-semibold text-white">Eventos por intervalo</h3>
                        </div>
                        <span class="font-mono text-xs text-cyan-200">LIVE / DEMO</span>
                    </div>
                    <svg class="soc-live-chart" viewBox="0 0 400 120" preserveAspectRatio="none" role="img" aria-label="Gráfica en vivo simulada de eventos">
                        <g class="soc-chart-grid">
                            <line x1="0" y1="20" x2="400" y2="20"></line>
                            <line x1="0" y1="55" x2="400" y2="55"></line>
                            <line x1="0" y1="90" x2="400" y2="90"></line>
                        </g>
                        <polygon data-soc-area points="0,82 36,71 72,76 108,55 144,64 180,45 216,59 252,38 288,47 324,30 360,42 400,23 400,120 0,120"></polygon>
                        <polyline data-soc-line data-soc-values="30,43,38,61,51,70,55,77,68,85,74,92" points="0,82 36,71 72,76 108,55 144,64 180,45 216,59 252,38 288,47 324,30 360,42 400,23"></polyline>
                    </svg>
                    <div class="mt-2 flex justify-between font-mono text-[9px] text-slate-600"><span>-60m</span><span>-45m</span><span>-30m</span><span>-15m</span><span>AHORA</span></div>
                </article>

                <article class="soc-chart-secondary border border-violet-400/25 bg-slate-950/75 p-4 sm:p-6">
                    <div class="mb-3 flex items-start justify-between gap-3">
                        <div>
                            <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-slate-500">Calidad de detección</p>
                            <h3 class="mt-1 text-base font-semibold text-white">Señales correlacionadas</h3>
                        </div>
                        <span class="font-mono text-xs text-violet-200">LIVE / DEMO</span>
                    </div>
                    <svg class="soc-live-chart" viewBox="0 0 400 120" preserveAspectRatio="none" role="img" aria-label="Gráfica en vivo simulada de señales correlacionadas">
                        <g class="soc-chart-grid">
                            <line x1="0" y1="20" x2="400" y2="20"></line>
                            <line x1="0" y1="55" x2="400" y2="55"></line>
                            <line x1="0" y1="90" x2="400" y2="90"></line>
                        </g>
                        <polygon data-soc-area points="0,53 36,61 72,44 108,69 144,57 180,73 216,46 252,63 288,39 324,51 360,31 400,43 400,120 0,120"></polygon>
                        <polyline data-soc-line data-soc-values="63,56,72,48,59,45,70,54,78,67,84,76" points="0,53 36,61 72,44 108,69 144,57 180,73 216,46 252,63 288,39 324,51 360,31 400,43"></polyline>
                    </svg>
                    <div class="mt-2 flex justify-between font-mono text-[9px] text-slate-600"><span>-60m</span><span>-45m</span><span>-30m</span><span>-15m</span><span>AHORA</span></div>
                </article>
            </div>
            <p class="mt-4 text-center text-xs text-slate-500">
                Panel demostrativo: cifras, nodos y actividad son datos sintéticos; no se ejecutan escaneos ni acciones sobre redes reales.
            </p>
        </div>
    </section>

    <!-- Formulario de Contacto -->
    <section id="home-contact" class="py-16 unified-section-primary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="home-contact-cards">
                <a href="mailto:{{ config('contact.email_to') }}" class="home-contact-card">
                    <span class="material-icons">mail</span>
                    <span><strong>Correo Electrónico</strong><small>{{ config('contact.email_to') }}</small></span>
                </a>
                <a href="tel:{{ config('contact.phone') }}" class="home-contact-card">
                    <span class="material-icons">call</span>
                    <span><strong>Teléfono</strong><small>{{ config('contact.phone') }}</small></span>
                </a>
                <div class="home-contact-card">
                    <span class="material-icons">support_agent</span>
                    <span><strong>Atención</strong><small>Remota en todo México</small></span>
                </div>
                <button type="button" class="home-contact-card home-contact-send" data-contact-open aria-controls="contactFormModal">
                    <span class="material-icons">send</span>
                    <span><strong>Enviar Mensaje</strong><small>Cuéntanos tu proyecto</small></span>
                </button>
            </div>
            <!-- Formulario de Contacto Premium -->
            <div id="contactFormModal" class="home-contact-modal" aria-hidden="true" hidden>
                <div class="home-contact-modal-backdrop" data-contact-close aria-hidden="true"></div>
                <div class="home-contact-modal-panel" role="dialog" aria-modal="true" aria-labelledby="contactModalTitle" aria-describedby="contactConsoleOutput" tabindex="-1">
            <div class="w-full max-w-4xl mx-auto">
                <div class="home-cli-card">
                    <div class="home-cli-bar">
                        <span class="home-cli-dot" aria-hidden="true"></span>
                        <span class="home-cli-dot" aria-hidden="true"></span>
                        <span class="home-cli-dot" aria-hidden="true"></span>
                        <span class="home-cli-path">nssec@academy: ~/contacto</span>
                        <span class="home-cli-secure">SESIÓN SEGURA</span>
                        <button type="button" class="home-cli-close" data-contact-close aria-label="Cerrar formulario de contacto">
                            <span class="material-icons" aria-hidden="true">close</span>
                        </button>
                    </div>
                    <div class="home-cli-body">
                        <div class="home-cli-heading">
                            <span class="material-icons" aria-hidden="true">terminal</span>
                            <div>
                                <h2 id="contactModalTitle">Envíanos un Mensaje</h2>
                                <p>Estamos aquí para ayudarte con tu proyecto</p>
                            </div>
                        </div>
                        <div id="contactConsoleOutput" class="home-cli-output" role="status" aria-live="polite">
                            <span class="home-cli-prompt">nssec@academy:~$</span>
                            Conexión segura establecida. Pulsa Enter para validar y continuar; usa Shift+Enter para saltos de línea en el mensaje.
                        </div>

                        <form id="contactForm" class="home-cli-form" action="{{ route('contact.store') }}" method="POST" novalidate>
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6">
                                    <div class="console-field form-group">
                                        <label for="nombre" class="block text-sm font-semibold text-slate-200 mb-3">
                                            <span class="flex items-center">
                                                <span class="material-icons text-cyan-400 mr-2">person</span>
                                                Nombre completo <span class="text-red-400 ml-1">*</span>
                                            </span>
                                        </label>
                                        <div class="relative group">
                            <input type="text" id="nombre" name="nombre" maxlength="255" required
                                                   class="w-full px-4 py-4 bg-slate-800/80 border border-slate-600/50 rounded-xl focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-400 transition-all duration-300 text-white placeholder-slate-400 hover:bg-slate-700/80 group-hover:border-slate-500"
                                                   placeholder="Tu nombre completo">
                                            <div class="absolute inset-0 rounded-xl bg-gradient-to-r from-cyan-500/10 to-blue-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
                                        <div class="invalid-feedback hidden text-red-400 text-sm mt-1"></div>
                                        <div class="valid-feedback hidden text-green-400 text-sm mt-1">
                                            <span class="material-icons text-xs">check_circle</span> Nombre válido
                                        </div>
                                    </div>
                        </div>
                        <div class="console-field">
                                    <label for="empresa" class="block text-sm font-semibold text-slate-200 mb-3">
                                <span class="flex items-center">
                                    <span class="material-icons text-cyan-400 mr-2">business</span>
                                    Empresa
                                </span>
                            </label>
                                    <div class="relative">
                            <input type="text" id="empresa" name="empresa" maxlength="255"
                                               class="w-full px-4 py-3 bg-slate-800 border border-slate-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-300 text-white placeholder-slate-400"
                                               placeholder="Nombre de tu empresa (opcional)">
                                    </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="console-field">
                                    <label for="email" class="block text-sm font-semibold text-slate-200 mb-3">
                                <span class="flex items-center">
                                    <span class="material-icons text-cyan-400 mr-2">email</span>
                                    Correo electrónico <span class="text-red-400 ml-1">*</span>
                                </span>
                            </label>
                                    <div class="relative">
                            <input type="email" id="email" name="email" maxlength="255" required
                                               class="w-full px-4 py-3 bg-slate-800 border border-slate-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-300 text-white placeholder-slate-400 peer"
                                               placeholder="tu@email.com">
                                        <div class="invalid-feedback hidden text-red-400 text-sm mt-1"></div>
                                        <div class="valid-feedback hidden text-green-400 text-sm mt-1">
                                            <span class="material-icons text-xs">check_circle</span> Email válido
                                        </div>
                                    </div>
                        </div>
                        <div class="console-field">
                                    <label for="telefono" class="block text-sm font-semibold text-slate-200 mb-3">
                                <span class="flex items-center">
                                    <span class="material-icons text-cyan-400 mr-2">phone</span>
                                    Teléfono
                                </span>
                            </label>
                                    <div class="relative">
                            <input type="tel" id="telefono" name="telefono"
                                               class="w-full px-4 py-3 bg-slate-800 border border-slate-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-300 text-white placeholder-slate-400"
                                               placeholder="Tu teléfono">
                                        <div class="valid-feedback hidden text-green-400 text-sm mt-1">
                                            <span class="material-icons text-xs">check_circle</span> Teléfono válido
                                        </div>
                                        <div class="invalid-feedback hidden text-red-400 text-sm mt-1"></div>
                                    </div>
                        </div>
                    </div>

                    <div class="console-field">
                                <label for="asunto" class="block text-sm font-semibold text-slate-200 mb-3">
                            <span class="flex items-center">
                                <span class="material-icons text-cyan-400 mr-2">subject</span>
                                Asunto <span class="text-red-400 ml-1">*</span>
                            </span>
                        </label>
                                <div class="relative">
                                    <select id="asunto" name="asunto" required
                                            class="w-full px-4 py-3 bg-slate-800 border border-slate-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-300 text-white hover:bg-slate-700 cursor-pointer">
                                        <option value="">Selecciona un asunto</option>
                                        <option value="consulta-general">Consulta General</option>
                                        <option value="cotizacion">Cotización de Servicios</option>
                                        <option value="soporte-tecnico">Soporte Técnico</option>
                                        <option value="colaboracion">Propuesta de Colaboración</option>
                                        <option value="trabajo">Oportunidad de Trabajo</option>
                                        <option value="otro">Otro</option>
                                    </select>
                                    <div class="invalid-feedback hidden text-red-400 text-sm mt-1"></div>
                                    <div class="valid-feedback hidden text-green-400 text-sm mt-1">
                                        <span class="material-icons text-xs">check_circle</span> Asunto válido
                                    </div>
                                </div>
                            </div>

                            <div class="console-field">
                                <label for="servicio" class="block text-sm font-semibold text-slate-200 mb-3">
                            <span class="flex items-center">
                                <span class="material-icons text-cyan-400 mr-2">build</span>
                                Servicio de interés
                            </span>
                        </label>
                                <div class="relative">
                        <select id="servicio" name="servicio"
                                            class="w-full px-4 py-3 bg-slate-800 border border-slate-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-300 text-white hover:bg-slate-700 cursor-pointer">
                                        <option value="">Selecciona un servicio (opcional)</option>
                            <option value="consultoria-ti">Consultoría TI</option>
                            <option value="ciberseguridad">Ciberseguridad</option>
                            <option value="auditorias">Auditorías</option>
                            <option value="soluciones-saas">Soluciones SaaS</option>
                            <option value="reingenieria">Reingeniería</option>
                            <option value="soluciones-medida">Soluciones a Medida</option>
                        </select>
                                    <div class="valid-feedback hidden text-green-400 text-sm mt-1">
                                        <span class="material-icons text-xs">check_circle</span> Servicio seleccionado
                                    </div>
                                </div>
                    </div>

                    <div class="console-field">
                                <label for="mensaje" class="block text-sm font-semibold text-slate-200 mb-3">
                            <span class="flex items-center">
                                <span class="material-icons text-cyan-400 mr-2">message</span>
                                Mensaje <span class="text-red-400 ml-1">*</span>
                            </span>
                        </label>
                                <div class="relative">
                                    <textarea id="mensaje" name="mensaje" rows="6" maxlength="500" required
                                              class="w-full px-4 py-3 bg-slate-800 border border-slate-600 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-300 text-white placeholder-slate-400 resize-none peer"
                                              placeholder="Cuéntanos más detalles sobre tu proyecto o necesidades..."></textarea>
                                    <div class="character-count text-slate-400 text-xs mt-1 text-right">0 / 500 caracteres</div>
                                    <div class="invalid-feedback hidden text-red-400 text-sm mt-1"></div>
                                    <div class="valid-feedback hidden text-green-400 text-sm mt-1">
                                        <span class="material-icons text-xs">check_circle</span> Mensaje válido
                                    </div>
                                </div>
                    </div>

                            <div class="home-cli-privacy">
                                <div class="relative">
                                    <input type="checkbox" id="privacidad" name="privacidad" required
                                           class="mt-1 h-4 w-4 text-cyan-600 focus:ring-cyan-500 border-slate-600 rounded bg-slate-800 transition-all duration-300">
                                    <div class="invalid-feedback hidden text-red-400 text-sm mt-1">Debes aceptar la política de privacidad</div>
                                </div>
                                <label for="privacidad" class="ml-3 text-sm text-slate-300 leading-relaxed">
                                    Acepto la <a href="{{ route('politica-privacidad') }}" class="text-cyan-400 hover:text-cyan-300 underline transition-colors duration-300">política de privacidad</a>
                                    y el tratamiento de mis datos personales <span class="text-red-400">*</span>
                                </label>
                            </div>

                            <div class="home-cli-actions">
                                    <button type="submit" id="submitBtn" class="home-cli-submit">
                            <span class="home-cli-submit-content">
                                <span id="submitText" class="flex items-center">
                                    <span class="material-icons mr-2">send</span>
                                    Enviar Mensaje
                                </span>
                                <span id="loadingText" class="hidden flex items-center">
                                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Enviando...
                                </span>
                                <span id="successText" class="hidden flex items-center">
                                    <span class="material-icons mr-2">check_circle</span>
                                    ¡Enviado!
                                </span>
                            </span>
                        </button>
                    </div>
                </form>
                            </div>
                        </div>
                </div>
                </div>
            </div>
        </div>
    </section>

    </div>
    <button id="contactModalLauncher" class="home-contact-launcher" type="button" data-contact-open aria-controls="contactFormModal" aria-haspopup="dialog" aria-expanded="false" aria-label="Abrir formulario de contacto">
        <span class="material-icons" aria-hidden="true">terminal</span>
        <span>Contacto</span>
    </button>
@endsection

@section('styles')
<style>
        .tech-gradient {
            background: linear-gradient(135deg, #1e293b 0%, #334155 25%, #0f172a 50%, #1e40af 75%, #0891b2 100%);
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .service-card {
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .service-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(6, 182, 212, 0.5);
            box-shadow: 0 20px 40px rgba(6, 182, 212, 0.2);
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .fade-in {
            animation: fadeIn 1s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .zoom-card {
            transition: all 0.3s;
            transform-origin: center;
            will-change: transform;
        }

        .zoom-card:hover {
            transform: scale(1.1);
            z-index: 10;
        }

        .services-grid {
            overflow: visible;
        }

        .services-grid .zoom-card {
            position: relative;
        }

        /* Estilos para tarjetas de servicios modernas */
        .service-card-modern {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        .service-card-modern:hover {
            border-color: rgba(6, 182, 212, 0.3);
            box-shadow: 0 20px 60px rgba(6, 182, 212, 0.2), 0 0 40px rgba(6, 182, 212, 0.1);
        }

        .service-card-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, transparent 50%, rgba(255, 255, 255, 0.05) 100%);
            border-radius: inherit;
            pointer-events: none;
        }

        /* Nuevos estilos para el hero potente */
        @keyframes gradient-x {
            0%, 100% {
                background-size: 200% 200%;
                background-position: left center;
            }
            50% {
                background-size: 200% 200%;
                background-position: right center;
            }
        }

        .animate-gradient-x {
            animation: gradient-x 4s ease infinite;
        }

        /* Partículas animadas */
        .particles-container {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .particle {
            position: absolute;
            background: rgba(6, 182, 212, 0.6);
            border-radius: 50%;
            pointer-events: none;
        }

        .particle-1 {
            width: 4px;
            height: 4px;
            top: 20%;
            left: 10%;
            animation: float-particle 8s infinite ease-in-out;
        }

        .particle-2 {
            width: 6px;
            height: 6px;
            top: 60%;
            left: 80%;
            background: rgba(147, 51, 234, 0.6);
            animation: float-particle 10s infinite ease-in-out reverse;
        }

        .particle-3 {
            width: 3px;
            height: 3px;
            top: 80%;
            left: 20%;
            background: rgba(59, 130, 246, 0.6);
            animation: float-particle 12s infinite ease-in-out;
            animation-delay: -2s;
        }

        .particle-4 {
            width: 5px;
            height: 5px;
            top: 30%;
            left: 70%;
            background: rgba(236, 72, 153, 0.6);
            animation: float-particle 9s infinite ease-in-out;
            animation-delay: -4s;
        }

        .particle-5 {
            width: 2px;
            height: 2px;
            top: 50%;
            left: 5%;
            animation: float-particle 15s infinite ease-in-out;
            animation-delay: -1s;
        }

        .particle-6 {
            width: 4px;
            height: 4px;
            top: 10%;
            left: 60%;
            background: rgba(34, 197, 94, 0.6);
            animation: float-particle 11s infinite ease-in-out reverse;
            animation-delay: -3s;
        }

        .particle-7 {
            width: 3px;
            height: 3px;
            top: 70%;
            left: 90%;
            background: rgba(251, 191, 36, 0.6);
            animation: float-particle 13s infinite ease-in-out;
            animation-delay: -5s;
        }

        .particle-8 {
            width: 5px;
            height: 5px;
            top: 40%;
            left: 40%;
            background: rgba(168, 85, 247, 0.6);
            animation: float-particle 7s infinite ease-in-out;
            animation-delay: -2.5s;
        }

        @keyframes float-particle {
            0%, 100% {
                transform: translateY(0px) translateX(0px) scale(1);
                opacity: 0.7;
            }
            25% {
                transform: translateY(-30px) translateX(10px) scale(1.2);
                opacity: 1;
            }
            50% {
                transform: translateY(-60px) translateX(-5px) scale(0.8);
                opacity: 0.5;
            }
            75% {
                transform: translateY(-30px) translateX(-10px) scale(1.1);
                opacity: 0.8;
            }
        }

        /* Efectos de hover mejorados para botones */
        .btn-glow:hover {
            box-shadow: 0 0 30px rgba(6, 182, 212, 0.6), 0 0 60px rgba(6, 182, 212, 0.4);
        }

        /* Animación de entrada para el hero */
        @keyframes hero-entrance {
            0% {
                opacity: 0;
                transform: translateY(50px) scale(0.9);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .hero-animate {
             animation: hero-entrance 1.5s ease-out;
         }

         /* Efectos de parallax */
         .parallax-section {
             transform-style: preserve-3d;
         }

         .parallax-element {
             position: absolute;
             will-change: transform;
         }

         .parallax-bg {
             will-change: transform;
         }

         /* Glassmorphism mejorado */
         .glass-effect-enhanced {
             background: rgba(255, 255, 255, 0.08);
             backdrop-filter: blur(20px);
             border: 1px solid rgba(255, 255, 255, 0.15);
             box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.1);
             transition: all 0.5s ease;
         }

         .glass-effect-enhanced:hover {
             background: rgba(255, 255, 255, 0.12);
             border-color: rgba(6, 182, 212, 0.3);
             box-shadow: 0 35px 70px rgba(6, 182, 212, 0.15), inset 0 1px 0 rgba(255, 255, 255, 0.2);
         }

         /* Animaciones dinámicas */
         .slide-up-animation {
             animation: slideUpFade 1s ease-out;
         }

         @keyframes slideUpFade {
             0% {
                 opacity: 0;
                 transform: translateY(60px);
             }
             100% {
                 opacity: 1;
                 transform: translateY(0);
             }
         }

         .floating-card {
             animation: floatingCard 6s ease-in-out infinite;
         }

         @keyframes floatingCard {
             0%, 100% {
                 transform: translateY(0px) rotateX(0deg);
             }
             50% {
                 transform: translateY(-10px) rotateX(1deg);
             }
         }

         .hover-lift {
             transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
         }

         .hover-lift:hover {
             transform: translateY(-8px) scale(1.02);
         }

         /* Efectos de texto */
         .text-glow {
             text-shadow: 0 0 20px rgba(168, 85, 247, 0.5), 0 0 40px rgba(192, 38, 211, 0.3);
         }

         .gradient-text {
             background: linear-gradient(45deg, #8b5cf6, #a855f7, #d946ef);
             background-size: 200% 200%;
             -webkit-background-clip: text;
             background-clip: text;
             -webkit-text-fill-color: transparent;
             animation: gradient-shift 3s ease infinite;
         }

         @keyframes gradient-shift {
             0%, 100% {
                 background-position: 0% 50%;
             }
             50% {
                 background-position: 100% 50%;
             }
         }

         /* Contador animado */
         .counter-animation {
             opacity: 0;
             transform: translateY(30px);
             transition: all 0.8s ease;
         }

         .counter-animation.animate {
             opacity: 1;
             transform: translateY(0);
         }

         .counter-number {
             font-family: 'Inter', sans-serif;
             font-weight: 900;
             letter-spacing: -0.02em;
         }

         /* Efectos de hover mejorados */
         .hover-glow:hover {
             box-shadow: 0 0 30px rgba(6, 182, 212, 0.4), 0 0 60px rgba(6, 182, 212, 0.2);
             transform: translateY(-2px);
         }

         /* Animación de entrada escalonada */
         .stagger-animation {
             animation: staggerFade 0.8s ease-out forwards;
             opacity: 0;
             transform: translateY(30px);
         }

         @keyframes staggerFade {
             to {
                 opacity: 1;
                 transform: translateY(0);
             }
         }

         /* Responsive parallax */
         @media (max-width: 768px) {
             .parallax-element {
                 display: none;
             }
         }

         /* Estilos para mejorar la experiencia táctil del carrusel */
         #success-stories-carousel {
             touch-action: pan-y pinch-zoom;
             -webkit-overflow-scrolling: touch;
         }

         #success-stories-carousel.dragging {
             transition: none !important;
         }

         /* Mejorar la respuesta táctil en dispositivos móviles */
         @media (max-width: 768px) {
             #success-stories-carousel {
                 cursor: grab;
             }
             
             #success-stories-carousel:active {
                 cursor: grabbing;
             }
             
             .success-story-card {
                 user-select: none;
                 -webkit-user-select: none;
                 -moz-user-select: none;
                 -ms-user-select: none;
             }
         }

         /* Mejoras adicionales de responsividad para el carrusel */
         @media (max-width: 640px) {
             .success-story-card {
                 min-height: 600px !important;
             }
             
             .success-story-card .flex {
                 gap: 1rem !important;
             }
         }

         @media (min-width: 641px) and (max-width: 768px) {
             .success-story-card {
                 min-height: 500px !important;
             }
         }

         #home-trust,
         #home-services,
         #home-technologies,
         #home-success-stories,
         #home-portfolio,
         #home-soc-dashboard,
         #home-contact {
             background-color: #0b0615;
         }

         #home-technologies,
         #home-success-stories,
         #home-portfolio,
         #home-soc-dashboard {
             background-image: linear-gradient(135deg, #090611 0%, #17102a 52%, #0b0615 100%);
         }

         #home-contact {
             background-image: linear-gradient(135deg, #0b0615 0%, #151024 52%, #0b0615 100%);
         }

         .soc-radar-stage {
             position: relative;
             display: grid;
             min-height: 320px;
             place-items: center;
             overflow: hidden;
             background: radial-gradient(ellipse at center, rgba(8, 145, 178, 0.1), transparent 68%);
         }

         .soc-radar-plane {
             position: relative;
             width: min(68vw, 290px);
             aspect-ratio: 1;
             border: 1px solid rgba(103, 232, 249, 0.35);
             border-radius: 50%;
             background:
                 repeating-radial-gradient(circle, transparent 0 30px, rgba(103, 232, 249, 0.2) 31px 32px),
                 linear-gradient(90deg, transparent 49.7%, rgba(103, 232, 249, 0.2) 50%, transparent 50.3%),
                 linear-gradient(0deg, transparent 49.7%, rgba(103, 232, 249, 0.2) 50%, transparent 50.3%),
                 radial-gradient(circle, rgba(8, 145, 178, 0.14), rgba(2, 6, 23, 0.92) 72%);
             box-shadow: 0 0 42px rgba(34, 211, 238, 0.1), inset 0 0 36px rgba(34, 211, 238, 0.08);
             transform: perspective(760px) rotateX(58deg) rotateZ(-18deg);
             transform-style: preserve-3d;
         }

         .soc-radar-plane::after {
             position: absolute;
             inset: 0;
             border-radius: inherit;
             background: conic-gradient(from 0deg, transparent 0deg 294deg, rgba(34, 211, 238, 0.02) 310deg, rgba(34, 211, 238, 0.42) 358deg, transparent 360deg);
             content: "";
             animation: soc-radar-rotate 7s linear infinite;
         }

         .soc-radar-blip {
             position: absolute;
             z-index: 1;
             width: 8px;
             height: 8px;
             border: 1px solid rgba(255, 255, 255, 0.8);
             border-radius: 50%;
             background: #67e8f9;
             box-shadow: 0 0 14px rgba(103, 232, 249, 0.9);
             animation: soc-blip-pulse 2.2s ease-in-out infinite;
         }

         .soc-radar-blip-one { top: 28%; left: 62%; }
         .soc-radar-blip-two { top: 62%; left: 31%; background: #c4b5fd; box-shadow: 0 0 14px rgba(196, 181, 253, 0.9); animation-delay: 0.4s; }
         .soc-radar-blip-three { top: 42%; left: 76%; background: #fcd34d; box-shadow: 0 0 14px rgba(252, 211, 77, 0.9); animation-delay: 0.8s; }
         .soc-radar-blip-four { top: 72%; left: 66%; animation-delay: 1.2s; }

         .soc-radar-coordinate {
             position: absolute;
             z-index: 2;
             font: 9px/1.4 ui-monospace, SFMono-Regular, Menlo, monospace;
             letter-spacing: 0.12em;
             color: rgba(165, 243, 252, 0.68);
         }

         .soc-radar-coordinate-top { top: 8px; left: 10px; }
         .soc-radar-coordinate-bottom { right: 10px; bottom: 8px; text-align: right; }

         .soc-live-indicator {
             width: 7px;
             height: 7px;
             border-radius: 50%;
             background: #34d399;
             box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.55);
             animation: soc-live-pulse 1.8s ease-out infinite;
         }

         .soc-live-chart {
             display: block;
             width: 100%;
             height: 140px;
             overflow: visible;
         }

         .soc-chart-grid line {
             stroke: rgba(148, 163, 184, 0.14);
             stroke-dasharray: 3 6;
             stroke-width: 1;
         }

         .soc-live-chart [data-soc-area] { fill: rgba(34, 211, 238, 0.1); }
         .soc-live-chart [data-soc-line] {
             fill: none;
             stroke: #67e8f9;
             stroke-linecap: round;
             stroke-linejoin: round;
             stroke-width: 2.5;
             vector-effect: non-scaling-stroke;
             transition: points 500ms ease;
         }

         .soc-chart-secondary [data-soc-area] { fill: rgba(167, 139, 250, 0.1); }
         .soc-chart-secondary [data-soc-line] { stroke: #c4b5fd; }

         @media (max-width: 640px) {
             .soc-radar-stage { min-height: 280px; }
             .soc-radar-plane { width: min(68vw, 220px); }
         }

         @keyframes soc-radar-rotate {
             to { transform: rotate(360deg); }
         }

         @keyframes soc-blip-pulse {
             0%, 100% { opacity: 0.65; transform: scale(0.85); }
             50% { opacity: 1; transform: scale(1.25); }
         }

         @keyframes soc-live-pulse {
             0% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.5); }
             100% { box-shadow: 0 0 0 8px rgba(52, 211, 153, 0); }
         }

         #home-trust [class*="bg-cyan-"],
         #home-trust [class*="bg-blue-"] {
             background-color: rgba(168, 85, 247, 0.1);
         }

         #home-trust [class*="text-cyan-"],
         #home-technologies [class*="text-cyan-"] {
             color: #c4b5fd !important;
         }

         #home-services .service-card-modern:hover {
             border-color: rgba(168, 85, 247, 0.45);
             box-shadow: 0 20px 60px rgba(124, 58, 237, 0.2), 0 0 40px rgba(168, 85, 247, 0.12);
         }

         #home-services .service-card-modern > div:first-child {
             background-image: linear-gradient(135deg, rgba(124, 58, 237, 0.2), rgba(192, 38, 211, 0.1), rgba(124, 58, 237, 0.2)) !important;
         }

         #home-services .service-card-modern [class*="-inset-2"],
         #home-services .service-card-modern .relative.w-14.h-14 {
             background-image: linear-gradient(135deg, #7c3aed, #c026d3) !important;
         }

         #home-services .service-card-modern h3,
         #home-services .service-card-modern:hover h3 {
             background-image: linear-gradient(90deg, #fff, #d8b4fe) !important;
         }

         #home-services .service-card-modern a[class*="group/link"] {
             background-image: linear-gradient(90deg, #7c3aed, #a855f7, #c026d3) !important;
         }

         #home-services .service-card-modern [class*="animate-pulse"][class*="rounded-full"],
         #home-services .service-card-modern [class*="animate-ping"][class*="rounded-full"] {
             background-color: #c084fc !important;
         }

         #home-technologies .tech-card {
             background: linear-gradient(135deg, rgba(91, 33, 182, 0.18), rgba(15, 10, 30, 0.92)) !important;
             border-color: rgba(168, 85, 247, 0.3) !important;
             box-shadow: 0 8px 32px rgba(124, 58, 237, 0.16) !important;
         }

         #home-technologies .tech-card:hover {
             border-color: rgba(192, 132, 252, 0.65) !important;
             box-shadow: 0 20px 50px rgba(124, 58, 237, 0.3) !important;
         }

         #home-technologies .tech-card > div:first-child {
             background-image: linear-gradient(135deg, rgba(124, 58, 237, 0.18), rgba(192, 38, 211, 0.08)) !important;
         }

         #home-technologies .tech-card:hover h3 {
             color: #d8b4fe !important;
         }

         #home-technologies .tech-card::after {
             background: linear-gradient(45deg, transparent, rgba(168, 85, 247, 0.5), transparent) !important;
         }

         #home-technologies .tech-filter-btn.active::after {
             background: linear-gradient(135deg, #7c3aed, #a855f7, #c026d3) !important;
         }

         #home-success-stories > div.absolute > div:first-child,
         #home-success-stories > div.absolute > div:nth-child(3) {
             background-image: radial-gradient(circle, rgba(168, 85, 247, 0.18), rgba(192, 38, 211, 0.04), transparent) !important;
         }

         #home-success-stories h2 span:first-child {
             background-image: linear-gradient(90deg, #fff, #d8b4fe, #fff) !important;
         }

         #home-success-stories.home-projects {
             padding: 42px 0 !important;
         }

         #home-success-stories.home-projects > div.max-w-7xl {
             padding-right: 22px;
             padding-left: 22px;
         }

         #home-success-stories.home-projects > div.max-w-7xl > div:first-child {
             margin-bottom: 28px;
         }

         #home-success-stories.home-projects h2 {
             margin-bottom: 8px;
             font-size: clamp(1.7rem, 4vw, 2.4rem);
         }

         #home-success-stories.home-projects h2 + div {
             margin-bottom: 12px;
         }

         #home-success-stories #casos-carousel {
             gap: 12px;
             overflow-x: auto;
             padding: 4px 2px 14px;
             scrollbar-width: none;
         }

         #home-success-stories #casos-carousel::-webkit-scrollbar {
             display: none;
         }

         #home-success-stories #casos-carousel > a {
             display: flex;
             flex: 0 0 calc((100% - 48px) / 5);
             flex-direction: column-reverse;
             justify-content: flex-end;
             gap: 8px;
             min-width: calc((100% - 48px) / 5);
             min-height: 205px;
             padding: 12px;
             border-color: rgba(96, 165, 250, 0.3);
             border-radius: 12px;
             background: linear-gradient(145deg, rgba(15, 23, 42, 0.96), rgba(4, 6, 16, 0.98));
             scroll-snap-align: start;
         }

         #home-success-stories #casos-carousel > a > div.flex-1 {
             align-items: flex-start;
             gap: 4px;
             width: 100%;
             text-align: left;
         }

         #home-success-stories #casos-carousel h3 {
             margin: 4px 0;
             font-size: 13px;
             line-height: 1.25;
         }

         #home-success-stories #casos-carousel p {
             display: -webkit-box;
             overflow: hidden;
             margin: 2px 0 4px;
             font-size: 9px;
             line-height: 1.45;
             -webkit-box-orient: vertical;
             -webkit-line-clamp: 2;
         }

         #home-success-stories .home-project-link {
             display: inline-flex;
             align-items: center;
             gap: 4px;
             color: #d8b4fe;
             font-size: 9px;
             font-weight: 700;
         }

         #home-success-stories .home-project-link .material-icons {
             font-size: 12px;
         }

         #home-success-stories #casos-carousel img,
         #home-success-stories #casos-carousel > a > div.w-full {
             width: 100%;
             height: 74px;
             min-height: 74px;
             object-fit: contain;
             border-radius: 7px;
         }

         #home-success-stories #casos-carousel > a > div.w-full {
             flex: 0 0 74px;
         }

         #home-success-stories #prev-caso,
         #home-success-stories #next-caso {
             width: 30px;
             height: 30px;
             border-color: rgba(139, 92, 246, 0.65);
             background: #100b22;
         }

         #home-success-stories [class*="text-cyan-"],
         #home-success-stories [class*="text-blue-"] {
             color: #d8b4fe !important;
         }

         #home-success-stories [class*="bg-cyan-"],
         #home-success-stories [class*="bg-blue-"] {
             background-color: rgba(168, 85, 247, 0.8) !important;
         }

         #home-success-stories [class*="border-cyan-"],
         #home-success-stories [class*="border-blue-"] {
             border-color: rgba(192, 132, 252, 0.7) !important;
         }

         #home-success-stories [class*="shadow-cyan-"],
         #home-success-stories [class*="shadow-blue-"] {
             --tw-shadow-color: rgba(168, 85, 247, 0.35) !important;
         }

         #home-success-stories [class*="group/card"]:hover {
             border-color: rgba(192, 132, 252, 0.65);
             box-shadow: 0 24px 60px rgba(124, 58, 237, 0.3);
         }

         #home-success-stories .carousel-dot {
             background-color: #7c3aed !important;
         }

         #home-success-stories .carousel-dot.w-8 {
             background-color: #c084fc !important;
         }

         #home-contact .max-w-4xl > div {
             border-color: rgba(168, 85, 247, 0.35);
         }

         #home-contact .max-w-4xl > div > div:first-child {
             background-image: linear-gradient(135deg, rgba(124, 58, 237, 0.14), rgba(192, 38, 211, 0.06), rgba(124, 58, 237, 0.14));
         }

         #home-contact [class*="text-cyan-"] {
             color: #c4b5fd !important;
         }

         #home-contact input:focus,
         #home-contact select:focus,
         #home-contact textarea:focus {
             --tw-ring-color: #a855f7;
             border-color: #c084fc;
         }

         #home-contact a[href="#"] {
             color: #c4b5fd;
         }

         #home-contact #submitBtn {
             background-image: linear-gradient(90deg, #7c3aed, #a855f7, #c026d3);
         }

         #home-contact #submitBtn:hover {
             box-shadow: 0 12px 30px rgba(168, 85, 247, 0.3);
         }

         body.home-page {
             background: #03040b !important;
         }

         .home-page-content {
             display: flex;
             flex-direction: column;
         }

         #home-hero { order: 1; }
         #home-trust { order: 2; }
         #home-technologies { order: 3; }
         #home-services { order: 4; }
         #home-success-stories { order: 5; }
         #home-why { order: 6; }
         #home-portfolio { order: 7; }
         #home-soc-dashboard { order: 8; }
         #home-contact { order: 9; }

         body.home-page #navbar {
             position: sticky;
             top: 0;
             z-index: 100;
             background: rgba(3, 4, 11, 0.96) !important;
             border-bottom: 1px solid rgba(139, 92, 246, 0.35);
             box-shadow: 0 8px 30px rgba(0, 0, 0, 0.35);
         }

         body.home-page #navbar > div > div {
             height: 60px;
         }

         body.home-page .home-brand-mark {
             display: grid;
             width: 34px;
             height: 34px;
             margin-right: 8px;
             place-items: center;
             border: 1px solid rgba(192, 132, 252, 0.75);
             border-radius: 50%;
             color: #d8b4fe;
             background: radial-gradient(circle, rgba(124, 58, 237, 0.45), rgba(3, 4, 11, 0.8));
             box-shadow: 0 0 18px rgba(139, 92, 246, 0.45);
             font-size: 20px;
         }

         body.home-page .home-brand-copy {
             display: flex;
             flex-direction: column;
             color: #fff;
             letter-spacing: 0.12em;
             line-height: 1;
         }

         body.home-page .home-brand-copy strong {
             font-size: 16px;
         }

         body.home-page .home-brand-copy small {
             margin-top: 4px;
             color: #a78bfa;
             font-size: 8px;
             letter-spacing: 0.2em;
         }

         body.home-page .home-nav-links {
             position: absolute;
             top: 50%;
             left: 50%;
             display: flex;
             align-items: center;
             gap: 8px;
             transform: translate(-50%, -50%);
         }

         body.home-page .home-nav-link {
             display: inline-flex;
             align-items: center;
             gap: 5px;
             padding: 8px 9px;
             border: 1px solid transparent;
             color: #cbd5e1;
             font-size: 11px;
             font-weight: 600;
             white-space: nowrap;
             transition: color 180ms ease, border-color 180ms ease, background 180ms ease;
         }

         body.home-page .home-nav-link .material-icons {
             color: #c4b5fd;
             font-size: 14px;
         }

         body.home-page .home-nav-link:hover {
             border-color: rgba(139, 92, 246, 0.5);
             color: #fff;
             background: rgba(124, 58, 237, 0.16);
         }

         body.home-page .home-country-badge,
         body.home-page .home-header-account {
             display: inline-flex;
             align-items: center;
             justify-content: center;
             gap: 5px;
             color: #e2e8f0;
             font-size: 10px;
             white-space: nowrap;
         }

         body.home-page .home-country-badge span {
             font-size: 9px;
             letter-spacing: 0.08em;
         }

         body.home-page .home-header-account {
             width: 30px;
             height: 30px;
             border: 1px solid rgba(139, 92, 246, 0.55);
             border-radius: 50%;
             color: #d8b4fe;
         }

         body.home-page #navbar #theme-toggle,
         body.home-page #navbar #theme-toggle-mobile,
         body.home-page #navbar #mobile-menu-button {
             color: #e9d5ff;
         }

         body.home-page #mobile-menu {
             border-color: rgba(139, 92, 246, 0.45);
         }

         .home-hero {
             min-height: 500px;
             isolation: isolate;
             border-bottom: 1px solid rgba(139, 92, 246, 0.3);
         }

         .home-hero-art {
             z-index: 0;
             width: 72%;
             opacity: 0.9;
         }

         .home-hero-art img {
             object-position: 76% center;
             filter: saturate(1.15) contrast(1.08);
         }

         .home-hero-shade {
             z-index: 1;
             background:
                 linear-gradient(90deg, #03040b 0%, rgba(3, 4, 11, 0.97) 28%, rgba(3, 4, 11, 0.74) 48%, rgba(3, 4, 11, 0.08) 100%),
                 linear-gradient(0deg, #03040b 0%, transparent 28%);
         }

         .home-hero-copy {
             padding: 20px 0;
         }

         .home-eyebrow {
             display: flex;
             align-items: center;
             gap: 9px;
             color: #c4b5fd;
             font-size: 11px;
             font-weight: 700;
             letter-spacing: 0.2em;
         }

         .home-eyebrow > span {
             width: 7px;
             height: 7px;
             border-radius: 50%;
             background: #a855f7;
             box-shadow: 0 0 12px #a855f7;
         }

         .home-eyebrow i,
         .home-hero-copy h2 i {
             color: #8b5cf6;
             font-style: normal;
         }

         .home-hero-title {
             margin: 14px 0 0;
             color: #fff;
             font-size: clamp(4rem, 8vw, 6.25rem);
             font-weight: 800;
             letter-spacing: -0.07em;
             line-height: 0.95;
             text-shadow: 0 0 35px rgba(139, 92, 246, 0.2);
         }

         .home-hero-title span {
             margin-left: 8px;
             color: #a855f7;
         }

         .home-hero-copy h2 {
             margin-top: 12px;
             color: #f8fafc;
             font-size: clamp(1.1rem, 2.4vw, 1.65rem);
             font-weight: 700;
         }

         .home-hero-description {
             max-width: 430px;
             margin-top: 20px;
             color: #cbd5e1;
             font-size: 15px;
             line-height: 1.7;
         }

         .home-hero-primary,
         .home-hero-secondary {
             display: inline-flex;
             align-items: center;
             justify-content: center;
             gap: 8px;
             min-height: 44px;
             padding: 0 16px;
             border: 1px solid rgba(192, 132, 252, 0.75);
             border-radius: 8px;
             color: #fff;
             font-size: 12px;
             font-weight: 700;
             transition: transform 180ms ease, box-shadow 180ms ease, background 180ms ease;
         }

         .home-hero-primary {
             background: linear-gradient(110deg, #7c3aed, #a855f7);
             box-shadow: 0 0 20px rgba(139, 92, 246, 0.3);
         }

         .home-hero-secondary {
             border-color: rgba(148, 163, 184, 0.5);
             background: rgba(15, 23, 42, 0.7);
         }

         .home-hero-primary .material-icons,
         .home-hero-secondary .material-icons {
             font-size: 16px;
         }

         .home-hero-primary:hover,
         .home-hero-secondary:hover {
             transform: translateY(-2px);
             box-shadow: 0 0 24px rgba(139, 92, 246, 0.42);
         }

         .home-hero-status {
             display: flex;
             flex-wrap: wrap;
             align-items: center;
             gap: 10px;
             margin-top: 24px;
             color: #e2e8f0;
             font-size: 11px;
         }

         .home-hero-status > span:first-child {
             display: inline-flex;
             align-items: center;
             gap: 7px;
         }

         .home-hero-status > span:first-child i {
             width: 8px;
             height: 8px;
             border-radius: 50%;
             background: #22c55e;
             box-shadow: 0 0 10px rgba(34, 197, 94, 0.75);
         }

         .home-hero-status b {
             color: #64748b;
             font-weight: 400;
         }

         .home-status-code {
             display: inline-flex;
             align-items: center;
             gap: 4px;
             color: #c4b5fd;
         }

         .home-status-code .material-icons {
             font-size: 14px;
         }

         #home-trust.home-focus-strip {
             padding: 15px 20px;
             background: #070914;
             border-bottom: 1px solid rgba(96, 165, 250, 0.2);
         }

         .home-focus-grid {
             display: grid;
             grid-template-columns: repeat(4, minmax(0, 1fr));
             max-width: 1180px;
             margin: 0 auto;
             overflow: hidden;
             border: 1px solid rgba(148, 163, 184, 0.18);
             border-radius: 14px;
             background: linear-gradient(110deg, rgba(15, 23, 42, 0.95), rgba(8, 10, 23, 0.96));
             box-shadow: 0 14px 34px rgba(0, 0, 0, 0.35);
         }

         .home-focus-item {
             display: flex;
             align-items: center;
             justify-content: center;
             gap: 12px;
             min-height: 72px;
             padding: 12px;
             border-right: 1px solid rgba(148, 163, 184, 0.14);
         }

         .home-focus-item:last-child {
             border-right: 0;
         }

         .home-focus-item > .material-icons {
             color: #60a5fa;
             font-size: 28px;
             filter: drop-shadow(0 0 8px rgba(59, 130, 246, 0.55));
         }

         .home-focus-item:nth-child(even) > .material-icons {
             color: #a78bfa;
             filter: drop-shadow(0 0 8px rgba(139, 92, 246, 0.55));
         }

         .home-focus-item strong,
         .home-focus-item small {
             display: block;
         }

         .home-focus-item strong {
             color: #f8fafc;
             font-size: 12px;
         }

         .home-focus-item small {
             margin-top: 3px;
             color: #94a3b8;
             font-size: 10px;
         }

         #home-technologies .tech-card {
             min-height: 115px;
             border-color: rgba(96, 165, 250, 0.3) !important;
             background: linear-gradient(145deg, rgba(15, 23, 42, 0.96), rgba(5, 7, 18, 0.97)) !important;
         }

         #home-technologies .tech-card:hover {
             border-color: rgba(139, 92, 246, 0.75) !important;
         }

         #home-why {
             padding: 72px 20px 55px;
             background:
                 radial-gradient(ellipse at 75% 50%, rgba(37, 99, 235, 0.12), transparent 40%),
                 linear-gradient(135deg, #080a16, #03040b 65%);
             border-top: 1px solid rgba(96, 165, 250, 0.2);
         }

         .home-why-grid {
             display: grid;
             grid-template-columns: 1fr 1fr;
             align-items: center;
             gap: 38px;
             max-width: 1120px;
             margin: 0 auto 34px;
         }

         .home-why-copy h2 {
             margin-top: 12px;
             color: #f8fafc;
             font-size: clamp(2rem, 4vw, 2.8rem);
             font-weight: 800;
         }

         .home-why-copy h2 span {
             color: #a78bfa;
         }

         .home-why-lead {
             max-width: 520px;
             margin-top: 12px;
             color: #cbd5e1;
             font-size: 14px;
             line-height: 1.7;
         }

         .home-why-copy ul {
             display: grid;
             gap: 10px;
             margin: 22px 0;
             padding: 0;
             color: #dbeafe;
             font-size: 13px;
             list-style: none;
         }

         .home-why-copy li {
             display: flex;
             align-items: center;
             gap: 9px;
         }

         .home-why-copy li .material-icons {
             display: grid;
             width: 19px;
             height: 19px;
             place-items: center;
             border-radius: 50%;
             color: #fff;
             background: #7c3aed;
             font-size: 13px;
         }

         .home-why-link {
             display: inline-flex;
             align-items: center;
             gap: 8px;
             padding: 10px 15px;
             border: 1px solid rgba(139, 92, 246, 0.75);
             border-radius: 7px;
             color: #f5f3ff;
             font-size: 12px;
             font-weight: 700;
             transition: background 180ms ease, box-shadow 180ms ease;
         }

         .home-why-link:hover {
             background: rgba(124, 58, 237, 0.2);
             box-shadow: 0 0 20px rgba(139, 92, 246, 0.28);
         }

         .home-why-link .material-icons {
             font-size: 16px;
         }

         .home-why-visual {
             position: relative;
             display: grid;
             min-height: 300px;
             place-items: center;
             overflow: hidden;
         }

         .home-why-globe {
             position: relative;
             z-index: 1;
             color: #60a5fa;
             font-size: clamp(180px, 28vw, 300px);
             filter: drop-shadow(0 0 28px rgba(59, 130, 246, 0.55));
         }

         .home-why-orbit {
             position: absolute;
             width: 75%;
             height: 72%;
             border: 1px solid rgba(139, 92, 246, 0.48);
             border-radius: 50%;
             transform: rotate(-24deg);
             box-shadow: 0 0 22px rgba(124, 58, 237, 0.2);
         }

         .home-why-orbit-two {
             width: 95%;
             height: 45%;
             border-color: rgba(59, 130, 246, 0.45);
             transform: rotate(28deg);
         }

         .home-why-badge {
             position: absolute;
             right: 3%;
             bottom: 12%;
             z-index: 2;
             display: grid;
             grid-template-columns: 1fr auto;
             gap: 4px 16px;
             min-width: 190px;
             padding: 15px;
             border: 1px solid rgba(139, 92, 246, 0.7);
             border-radius: 10px;
             background: rgba(5, 7, 20, 0.92);
             box-shadow: 0 0 28px rgba(124, 58, 237, 0.3);
             color: #fff;
         }

         .home-why-badge strong {
             font-size: 15px;
         }

         .home-why-badge span:not(.material-icons) {
             grid-column: 1;
             color: #cbd5e1;
             font-size: 11px;
         }

         .home-why-badge .material-icons {
             grid-column: 2;
             grid-row: 1 / span 2;
             align-self: center;
             color: #a78bfa;
             font-size: 28px;
         }

         .home-terminal {
             position: relative;
             max-width: 1120px;
             margin: 0 auto;
             overflow: hidden;
             border: 1px solid rgba(96, 165, 250, 0.65);
             border-radius: 12px;
             background: linear-gradient(110deg, rgba(8, 12, 24, 0.98), rgba(4, 7, 18, 0.96));
             box-shadow: 0 0 24px rgba(37, 99, 235, 0.2), inset 0 0 25px rgba(59, 130, 246, 0.06);
             font-family: Consolas, monospace;
         }

         .home-terminal-head {
             display: grid;
             grid-template-columns: 1fr auto 1fr;
             align-items: center;
             min-height: 36px;
             padding: 0 13px;
             border-bottom: 1px solid rgba(148, 163, 184, 0.18);
             background: rgba(15, 23, 42, 0.72);
             color: #e2e8f0;
             font-size: 11px;
         }

         .home-terminal-head > span {
             display: flex;
             gap: 6px;
         }

         .home-terminal-head i {
             width: 9px;
             height: 9px;
             border-radius: 50%;
             background: #ef4444;
         }

         .home-terminal-head i:nth-child(2) {
             background: #facc15;
         }

         .home-terminal-head i:nth-child(3) {
             background: #22c55e;
         }

         .home-terminal-body {
             position: relative;
             z-index: 1;
             padding: 15px 18px 17px;
             color: #cbd5e1;
             font-size: 11px;
             line-height: 1.85;
         }

         .home-terminal-body p {
             margin: 0;
         }

         .home-terminal-body b,
         .home-terminal-prompt {
             color: #a3e635;
         }

         .home-terminal-prompt {
             margin-top: 8px !important;
             font-weight: 700;
         }

         .home-terminal-prompt i {
             display: inline-block;
             width: 8px;
             height: 12px;
             margin-left: 4px;
             vertical-align: middle;
             background: #22c55e;
             animation: home-terminal-cursor 1s steps(2, start) infinite;
         }

         .home-terminal-mark {
             position: absolute;
             right: 4%;
             bottom: -28px;
             color: rgba(139, 92, 246, 0.15);
             font-size: 160px;
         }

         @keyframes home-terminal-cursor {
             to { visibility: hidden; }
         }

         .home-contact-cards {
             display: grid;
             grid-template-columns: repeat(4, minmax(0, 1fr));
             gap: 12px;
             margin: 0 auto 30px;
         }

         .home-contact-card {
             display: flex;
             align-items: center;
             gap: 10px;
             min-width: 0;
             padding: 13px 12px;
             border: 1px solid rgba(96, 165, 250, 0.25);
             border-radius: 9px;
             background: linear-gradient(135deg, rgba(15, 23, 42, 0.9), rgba(6, 8, 20, 0.92));
             color: #fff;
             text-decoration: none;
             transition: border-color 180ms ease, transform 180ms ease, box-shadow 180ms ease;
         }

         .home-contact-card:hover {
             transform: translateY(-2px);
             border-color: rgba(139, 92, 246, 0.7);
             box-shadow: 0 8px 24px rgba(124, 58, 237, 0.18);
         }

         .home-contact-card > .material-icons {
             display: grid;
             width: 32px;
             height: 32px;
             flex: 0 0 32px;
             place-items: center;
             border-radius: 8px;
             color: #c4b5fd;
             background: rgba(124, 58, 237, 0.2);
             font-size: 17px;
         }

         .home-contact-card strong,
         .home-contact-card small {
             display: block;
             overflow: hidden;
             text-overflow: ellipsis;
             white-space: nowrap;
         }

         .home-contact-card strong {
             font-size: 10px;
         }

         .home-contact-card small {
             margin-top: 4px;
             color: #94a3b8;
             font-size: 9px;
         }

         .home-contact-send {
             border-color: rgba(168, 85, 247, 0.65);
             background: linear-gradient(110deg, #6d28d9, #9333ea);
         }

         .home-contact-send > .material-icons,
         .home-contact-send small {
             color: #fff;
             background: transparent;
         }

         body.home-page footer {
             border-top-color: rgba(139, 92, 246, 0.35) !important;
             background: linear-gradient(180deg, #070713, #03040b) !important;
         }

         body.home-page footer a:hover {
             color: #c4b5fd !important;
         }

         @media (max-width: 767px) {
             body.home-page .home-nav-links {
                 right: 112px;
                 left: 126px;
                 justify-content: space-between;
                 gap: 2px;
                 transform: translateY(-50%);
             }

             body.home-page .home-nav-link {
                 flex-direction: column;
                 gap: 1px;
                 padding: 4px 2px;
                 font-size: 9px;
             }

             body.home-page .home-nav-link .material-icons {
                 font-size: 13px;
             }

             body.home-page .home-country-badge span {
                 display: none;
             }

             body.home-page .home-header-account {
                 display: none;
             }

             .home-hero {
                 min-height: 470px;
             }

             .home-hero-art {
                 width: 100%;
                 opacity: 0.7;
             }

             .home-hero-shade {
                 background:
                     linear-gradient(90deg, rgba(3, 4, 11, 0.97) 0%, rgba(3, 4, 11, 0.86) 55%, rgba(3, 4, 11, 0.36) 100%),
                     linear-gradient(0deg, #03040b 0%, transparent 32%);
             }

             .home-hero-copy {
                 max-width: 470px;
             }

             #home-services .service-card-modern {
                 padding: 14px;
                 border-radius: 12px;
             }

             #home-services .service-card-modern h3 {
                 font-size: 14px;
             }

             #home-services .service-card-modern p {
                 margin-bottom: 12px;
                 font-size: 10px;
                 line-height: 1.5;
             }

             #home-services .service-card-modern .relative.w-14.h-14 {
                 width: 42px;
                 height: 42px;
             }

             #home-services .service-card-modern svg {
                 width: 22px;
                 height: 22px;
             }

             #home-services .service-card-modern a[class*="group/link"] {
                 width: 100%;
                 padding: 8px 10px;
                 font-size: 11px;
             }

             .home-hero-title {
                 font-size: clamp(3.5rem, 12vw, 5rem);
             }

             .home-focus-grid {
                 grid-template-columns: repeat(4, minmax(0, 1fr));
             }

             .home-focus-item {
                 flex-direction: column;
                 gap: 4px;
                 min-height: 76px;
                 padding: 8px 3px;
                 text-align: center;
             }

             .home-focus-item > .material-icons {
                 font-size: 22px;
             }

             .home-focus-item strong {
                 font-size: 9px;
             }

             .home-focus-item small {
                 display: none;
             }

             .home-contact-cards {
                 grid-template-columns: repeat(4, minmax(0, 1fr));
                 gap: 7px;
             }

             .home-contact-card {
                 flex-direction: column;
                 justify-content: center;
                 gap: 5px;
                 padding: 9px 5px;
                 text-align: center;
             }

             .home-contact-card > .material-icons {
                 width: 27px;
                 height: 27px;
                 flex-basis: 27px;
             }

             .home-contact-card strong {
                 font-size: 8px;
             }

             .home-contact-card small {
                 font-size: 7px;
             }

             .home-why-grid {
                 grid-template-columns: 1fr 1fr;
                 gap: 18px;
             }

             .home-why-visual {
                 min-height: 240px;
             }

             .home-why-badge {
                 right: 0;
                 bottom: 8%;
                 min-width: 145px;
                 padding: 10px;
             }

             #home-success-stories #casos-carousel > a {
                 flex-basis: calc((100% - 48px) / 5);
                 min-width: calc((100% - 48px) / 5);
                 padding: 9px;
             }
         }

         @media (max-width: 480px) {
             body.home-page .home-nav-links {
                 right: 92px;
                 left: 108px;
             }

             body.home-page .home-nav-link span:last-child {
                 display: none;
             }

             body.home-page .home-nav-link {
                 padding: 6px 5px;
             }

             .home-eyebrow {
                 font-size: 9px;
                 letter-spacing: 0.13em;
             }

             .home-hero-description {
                 max-width: 300px;
                 font-size: 13px;
             }

             #home-services .service-card-modern {
                 padding: 10px;
             }

             #home-services .service-card-modern h3 {
                 font-size: 12px;
             }

             #home-services .service-card-modern p {
                 font-size: 9px;
             }

             .home-status-code {
                 display: none;
             }

             .home-focus-grid {
                 grid-template-columns: repeat(2, minmax(0, 1fr));
             }

             .home-focus-item:nth-child(2) {
                 border-right: 0;
             }

             .home-focus-item:nth-child(-n+2) {
                 border-bottom: 1px solid rgba(148, 163, 184, 0.14);
             }

             .home-contact-cards {
                 grid-template-columns: repeat(2, minmax(0, 1fr));
             }

             .home-contact-card {
                 flex-direction: row;
                 justify-content: flex-start;
                 gap: 8px;
                 text-align: left;
             }

             .home-contact-card strong {
                 font-size: 9px;
             }

             .home-contact-card small {
                 font-size: 8px;
             }

             .home-why-section {
                 padding: 54px 16px 40px !important;
             }

             .home-why-grid {
                 grid-template-columns: 1fr;
             }

             .home-why-visual {
                 min-height: 220px;
             }

             .home-why-globe {
                 font-size: 190px;
             }

             .home-terminal-body {
                 font-size: 9px;
             }

             #home-success-stories #casos-carousel > a {
                 flex-basis: calc((100% - 12px) / 2);
                 min-width: calc((100% - 12px) / 2);
             }
         }

             .home-contact-modal[hidden] {
                 display: none !important;
             }

             .home-contact-modal {
                 position: fixed;
                 inset: 0;
                 z-index: 10000;
                 display: grid;
                 place-items: center;
                 padding: 16px;
                 background: rgba(2, 4, 10, 0.78);
                 backdrop-filter: blur(8px);
             }

             .home-contact-modal-backdrop {
                 position: absolute;
                 inset: 0;
             }

             .home-contact-modal-panel {
                 position: relative;
                 z-index: 1;
                 width: min(760px, 100%);
                 max-height: calc(100vh - 32px);
                 max-height: calc(100dvh - 32px);
                 overflow-y: auto;
                 overscroll-behavior: contain;
                 scrollbar-color: #6d5aa8 #0b0c13;
             }

             .home-contact-modal-panel:focus {
                 outline: none;
             }

             .home-contact-launcher {
                 position: fixed;
                 right: 16px;
                 bottom: 16px;
                 z-index: 80;
                 display: inline-flex;
                 min-height: 54px;
                 align-items: center;
                 justify-content: center;
                 gap: 9px;
                 padding: 0 16px;
                 border: 1px solid rgba(196, 181, 253, 0.62);
                 border-radius: 9px;
                 background: linear-gradient(135deg, #5b21b6, #7c3aed 60%, #9333ea);
                 box-shadow: 0 12px 32px rgba(76, 29, 149, 0.42), 0 0 24px rgba(168, 85, 247, 0.24);
                 color: #fff;
                 font: 700 12px/1 ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
                 letter-spacing: 0.04em;
                 transition: transform 160ms ease, box-shadow 160ms ease;
             }

             .home-contact-launcher:hover {
                 transform: translateY(-2px);
                 box-shadow: 0 16px 38px rgba(76, 29, 149, 0.52), 0 0 30px rgba(168, 85, 247, 0.34);
             }

             .home-contact-launcher:focus-visible,
             .home-cli-close:focus-visible,
             .home-cli-submit:focus-visible {
                 outline: 2px solid #c4b5fd;
                 outline-offset: 3px;
             }

             .home-contact-launcher .material-icons {
                 font-size: 22px;
             }

             button.home-contact-card {
                 cursor: pointer;
                 font: inherit;
                 text-align: left;
             }

         .home-cli-card {
             overflow: hidden;
             border: 1px solid rgba(148, 163, 184, 0.22);
             border-radius: 12px;
             background: #070a10;
             box-shadow: 0 24px 70px rgba(0, 0, 0, 0.42), 0 0 35px rgba(124, 58, 237, 0.1);
         }

         #home-contact .home-cli-card {
             border-color: rgba(148, 163, 184, 0.22);
         }

         .home-cli-bar {
             display: flex;
             align-items: center;
             gap: 8px;
             min-height: 44px;
             padding: 0 16px;
             border-bottom: 1px solid rgba(148, 163, 184, 0.16);
             background: #0c1018;
             color: #94a3b8;
             font: 12px/1 ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
         }

         #home-contact .home-cli-card > .home-cli-bar {
             background: #0c1018 !important;
             background-image: none !important;
         }

         .home-cli-dot {
             width: 9px;
             height: 9px;
             border-radius: 50%;
             background: #ef4444;
         }

         .home-cli-dot:nth-child(2) { background: #f59e0b; }
         .home-cli-dot:nth-child(3) { background: #22c55e; }

         .home-cli-path {
             margin-left: 8px;
             color: #cbd5e1;
         }

         .home-cli-secure {
             margin-left: auto;
             color: #4ade80;
             font-size: 10px;
             letter-spacing: 0.08em;
         }

         .home-cli-close {
             display: grid;
             width: 30px;
             height: 30px;
             flex: 0 0 30px;
             place-items: center;
             margin-left: 10px;
             border: 1px solid rgba(148, 163, 184, 0.2);
             border-radius: 5px;
             background: transparent;
             color: #cbd5e1;
         }

         .home-cli-close:hover {
             border-color: rgba(248, 113, 113, 0.6);
             color: #fca5a5;
         }

         .home-cli-body {
             padding: clamp(20px, 4vw, 36px);
         }

         .home-cli-heading {
             display: flex;
             align-items: center;
             gap: 14px;
             margin-bottom: 22px;
         }

         .home-cli-heading > .material-icons {
             color: #a78bfa;
             font-size: 30px;
         }

         .home-cli-heading h2 {
             margin: 0 0 4px;
             color: #f8fafc;
             font-size: clamp(22px, 3vw, 30px);
             font-weight: 750;
         }

         .home-cli-heading p {
             margin: 0;
             color: #94a3b8;
             font-size: 14px;
         }

         .home-cli-output {
             margin-bottom: 24px;
             padding: 12px 14px;
             border: 1px solid rgba(74, 222, 128, 0.16);
             border-radius: 6px;
             background: rgba(3, 7, 12, 0.8);
             color: #a7f3d0;
             font: 12px/1.6 ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
         }

         .home-cli-prompt {
             margin-right: 8px;
             color: #4ade80;
         }

         .home-cli-output.is-error { color: #fca5a5; }
         .home-cli-output.is-success { color: #86efac; }

         .home-cli-form {
             display: grid;
             gap: 18px;
         }

         #contactForm > .grid {
             grid-template-columns: minmax(0, 1fr);
             gap: 18px;
         }

         #contactForm .console-field {
             display: flex;
             min-width: 0;
             flex-direction: column;
             gap: 7px;
         }

         #contactForm .console-field label {
             display: block;
             margin: 0;
             color: #cbd5e1;
             font: 600 12px/1.5 ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
             letter-spacing: 0.02em;
         }

         #contactForm .console-field label::before {
             content: "nssec@academy:~$ ";
             color: #a78bfa;
         }

         #contactForm .console-field label .material-icons {
             display: none;
         }

         #contactForm .console-field label > span.flex {
             display: inline;
         }

         #contactForm .console-field input:not([type="checkbox"]),
         #contactForm .console-field select,
         #contactForm .console-field textarea {
             width: 100%;
             min-height: 46px;
             padding: 12px 14px;
             border: 1px solid #263244;
             border-radius: 5px;
             outline: none;
             background: #03060b !important;
             box-shadow: none !important;
             color: #e2e8f0 !important;
             font: 14px/1.5 ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
             transition: border-color 160ms ease, box-shadow 160ms ease;
         }

         #contactForm .console-field textarea {
             min-height: 150px;
             resize: vertical;
         }

         #contactForm .console-field input::placeholder,
         #contactForm .console-field textarea::placeholder {
             color: #64748b;
             opacity: 1;
         }

         #contactForm .console-field input:focus,
         #contactForm .console-field select:focus,
         #contactForm .console-field textarea:focus {
             border-color: #a78bfa !important;
             box-shadow: 0 0 0 3px rgba(167, 139, 250, 0.14) !important;
         }

         #contactForm .console-field .absolute {
             display: none;
         }

         #contactForm .console-field .invalid-feedback:not(.hidden),
         #contactForm .home-cli-privacy .invalid-feedback:not(.hidden) {
             display: block;
             color: #fca5a5;
             font: 12px/1.5 ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
         }

         #contactForm .console-field .valid-feedback:not(.hidden) {
             display: block;
             color: #86efac;
             font: 12px/1.5 ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
         }

         #contactForm .console-field .is-invalid,
         #contactForm .home-cli-privacy .is-invalid {
             border-color: #f87171 !important;
         }

         #contactForm .console-field .is-valid {
             border-color: #4ade80 !important;
         }

         #contactForm .character-count {
             color: #64748b !important;
             font: 11px/1.5 ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
         }

         .home-cli-privacy {
             display: flex;
             align-items: flex-start;
             gap: 12px;
             padding: 14px;
             border: 1px solid rgba(148, 163, 184, 0.16);
             border-radius: 6px;
             background: rgba(3, 6, 11, 0.65);
         }

         .home-cli-privacy input[type="checkbox"] {
             width: 17px;
             height: 17px;
             flex: 0 0 auto;
             margin: 2px 0 0;
             accent-color: #a78bfa;
         }

         .home-cli-privacy label {
             color: #cbd5e1;
             font-size: 13px;
             line-height: 1.6;
         }

         .home-cli-privacy a { color: #c4b5fd !important; }

         .home-cli-actions { display: flex; justify-content: flex-start; }

         .home-cli-submit {
             display: inline-flex;
             min-height: 46px;
             align-items: center;
             justify-content: center;
             padding: 0 20px;
             border: 1px solid rgba(167, 139, 250, 0.55);
             border-radius: 5px;
             background: #171126;
             color: #e9d5ff;
             font: 700 13px/1 ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
             transition: background 160ms ease, border-color 160ms ease, transform 160ms ease;
         }

         .home-cli-submit:hover:not(:disabled) {
             transform: translateY(-1px);
             border-color: #c4b5fd;
             background: #24183d;
         }

         .home-cli-submit:disabled {
             cursor: wait;
             opacity: 0.65;
         }

         .home-cli-submit .hidden {
             display: none !important;
         }

         @media (max-width: 640px) {
             .home-cli-bar { padding: 0 12px; }
             .home-cli-secure { font-size: 8px; }
             .home-cli-heading { align-items: flex-start; }
             #contactForm .console-field input:not([type="checkbox"]),
             #contactForm .console-field select,
             #contactForm .console-field textarea { font-size: 13px; }
         }

         @media (min-width: 640px) {
             .home-contact-launcher { right: 128px; }
         }

         @media (prefers-reduced-motion: reduce) {
             .home-contact-launcher,
             .home-cli-close { transition: none; }
             .soc-radar-plane::after,
             .soc-radar-blip,
             .soc-live-indicator { animation: none; }
         }
 </style>
 @endsection

@section('scripts')
<script>
    // Elementos DOM
    const carouselContainer = document.getElementById('carousel-container');
    const clientName = document.getElementById('client-name');
    const clientPosition = document.getElementById('client-position');
    const clientTestimonial = document.getElementById('client-testimonial');
    const clientDots = document.querySelectorAll('.client-dot');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const carouselItems = document.querySelectorAll('.carousel-item');

    let currentIndex = 0;

    function hasClientTestimonials() {
        return Boolean(
            carouselContainer &&
            clientName &&
            clientPosition &&
            clientTestimonial &&
            document.getElementById('testimonial-card') &&
            typeof clientsData !== 'undefined' &&
            Array.isArray(clientsData) &&
            clientsData.length
        );
    }

    // Función para actualizar el carrusel y testimonial
    function updateCarousel(index) {
        if (!hasClientTestimonials()) return;

        // Mover el carrusel al logo seleccionado
        const translateX = -index * 100;
        carouselContainer.style.transform = `translateX(${translateX}%)`;

        // Añadir clase de transición para animación del testimonial
        const card = document.getElementById('testimonial-card');
        card.classList.add('opacity-0');

        setTimeout(() => {
            // Actualizar contenido del testimonial
            clientName.textContent = clientsData[index].name;
            clientPosition.textContent = clientsData[index].position;
            clientTestimonial.textContent = clientsData[index].testimonial;

            // Actualizar dots activos
            clientDots.forEach(dot => dot.classList.remove('active', 'bg-cyan-400'));
            clientDots[index].classList.add('active', 'bg-cyan-400');

            // Mostrar tarjeta con animación
            card.classList.remove('opacity-0');
        }, 300);
    }

    // Función para ir al siguiente slide
    function nextSlide() {
        if (!hasClientTestimonials()) return;
        currentIndex = (currentIndex + 1) % clientsData.length;
        updateCarousel(currentIndex);
    }

    // Función para ir al slide anterior
    function prevSlide() {
        if (!hasClientTestimonials()) return;
        currentIndex = (currentIndex - 1 + clientsData.length) % clientsData.length;
        updateCarousel(currentIndex);
    }

    // Inicializar con el primer cliente
    updateCarousel(0);

    // Event listeners para los botones de navegación
    if (nextBtn) nextBtn.addEventListener('click', nextSlide);
    if (prevBtn) prevBtn.addEventListener('click', prevSlide);

    // Event listeners para los dots
    clientDots.forEach(dot => {
        dot.addEventListener('click', function() {
            const index = parseInt(this.getAttribute('data-index'));
            currentIndex = index;
            updateCarousel(index);
        });
    });

    // Event listeners para los logos del carrusel
    carouselItems.forEach((item, index) => {
        item.addEventListener('click', () => {
            currentIndex = index;
            updateCarousel(index);
        });
    });

    // Cambio automático deshabilitado - solo navegación manual

    // Efectos de parallax solo para elementos decorativos
    function initParallax() {
        const parallaxElements = document.querySelectorAll('.parallax-element');

        function updateParallax() {
            const scrollTop = window.pageYOffset;

            // Solo aplicar parallax a elementos decorativos, no a secciones completas
            parallaxElements.forEach(element => {
                const speed = parseFloat(element.dataset.speed) || 0.3;
                const rect = element.getBoundingClientRect();
                const yPos = -(scrollTop * speed * 0.5); // Reducir el efecto
                element.style.transform = `translateY(${yPos}px)`;
            });
        }

        let ticking = false;
        function requestTick() {
            if (!ticking) {
                requestAnimationFrame(() => {
                    updateParallax();
                    ticking = false;
                });
                ticking = true;
            }
        }

        window.addEventListener('scroll', requestTick);
        updateParallax();
    }

    // Contador animado
    function initCounters() {
        const counters = document.querySelectorAll('.counter-animation');
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = parseInt(counter.dataset.target);
                    const numberElement = counter.querySelector('.counter-number');

                    counter.classList.add('animate');

                    let current = 0;
                    const increment = target / 100;
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            current = target;
                            clearInterval(timer);
                        }

                        if (target === 100) {
                            numberElement.textContent = Math.floor(current) + '%';
                        } else {
                            numberElement.textContent = Math.floor(current) + '+';
                        }
                    }, 20);

                    observer.unobserve(counter);
                }
            });
        }, observerOptions);

        counters.forEach(counter => {
            observer.observe(counter);
        });
    }

    // Animaciones escalonadas
    function initStaggerAnimations() {
        const elements = document.querySelectorAll('.hover-lift');
        elements.forEach((element, index) => {
            element.style.animationDelay = `${index * 0.1}s`;
            element.classList.add('stagger-animation');
        });
    }

    // Smooth scroll mejorado
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                if (this.hasAttribute('data-contact-open')) return;
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    // Efecto de escritura animada
    document.addEventListener('DOMContentLoaded', function() {
        const texts = [
            { element: 'typewriter-1', text: 'Soluciones', delay: 0 },
            { element: 'typewriter-2', text: 'Tecnológicas', delay: 1500 },
            { element: 'typewriter-3', text: 'que Transforman', delay: 3000 }
        ];

        function typeWriter(elementId, text, delay = 0) {
            setTimeout(() => {
                const element = document.getElementById(elementId);
                if (!element) return;
                let i = 0;

                function type() {
                    if (i < text.length) {
                        element.innerHTML += text.charAt(i);
                        i++;
                        setTimeout(type, 100); // Velocidad de escritura
                    }
                }

                type();
            }, delay);
        }

        // Iniciar animaciones de escritura
        texts.forEach(item => {
            typeWriter(item.element, item.text, item.delay);
        });
    });

    // JavaScript para el carrusel de casos de éxito
    document.addEventListener('DOMContentLoaded', function() {
        const carousel = document.getElementById('success-stories-carousel');
        const prevBtn = document.getElementById('prev-success-story');
        const nextBtn = document.getElementById('next-success-story');
        const dots = document.querySelectorAll('.success-story-dot');

        if (!carousel || !dots.length) return; // Si no hay carousel o dots, salir

        let currentIndex = 0;
        const totalSlides = dots.length; // Usar el número dinámico de casos de éxito
        
        // Variables para detección de swipe
        let touchStartX = 0;
        let touchEndX = 0;
        let isDragging = false;
        let startTransform = 0;

        function updateCarousel() {
            const translateX = -currentIndex * 100;
            carousel.style.transform = `translateX(${translateX}%)`;

            // Actualizar indicadores
            dots.forEach((dot, index) => {
                if (index === currentIndex) {
                    dot.classList.remove('bg-slate-600');
                    dot.classList.add('bg-cyan-400');
                } else {
                    dot.classList.remove('bg-cyan-400');
                    dot.classList.add('bg-slate-600');
                }
            });
        }

        function nextSlide() {
            currentIndex = (currentIndex + 1) % totalSlides;
            updateCarousel();
        }

        function prevSlide() {
            currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
            updateCarousel();
        }

        function goToSlide(index) {
            currentIndex = index;
            updateCarousel();
        }


        // Funciones para detección de swipe
        function handleTouchStart(e) {
            touchStartX = e.touches[0].clientX;
            isDragging = true;
            
            // Agregar clase dragging para deshabilitar transiciones
            carousel.classList.add('dragging');
            
            // Obtener la transformación actual
            const currentTransform = carousel.style.transform;
            const match = currentTransform.match(/translateX\(([^)]+)\)/);
            startTransform = match ? parseFloat(match[1]) : 0;
        }

        function handleTouchMove(e) {
            if (!isDragging) return;
            
            e.preventDefault(); // Prevenir scroll vertical
            touchEndX = e.touches[0].clientX;
            
            const diffX = touchEndX - touchStartX;
            const currentTranslateX = startTransform + (diffX / carousel.offsetWidth) * 100;
            
            // Aplicar transformación en tiempo real
            carousel.style.transform = `translateX(${currentTranslateX}%)`;
        }

        function handleTouchEnd(e) {
            if (!isDragging) return;
            
            isDragging = false;
            touchEndX = e.changedTouches[0].clientX;
            
            // Remover clase dragging para habilitar transiciones
            carousel.classList.remove('dragging');
            
            const diffX = touchEndX - touchStartX;
            const threshold = 50; // Mínimo de píxeles para considerar un swipe
            
            if (Math.abs(diffX) > threshold) {
                if (diffX > 0) {
                    // Swipe hacia la derecha - slide anterior
                    prevSlide();
                } else {
                    // Swipe hacia la izquierda - slide siguiente
                    nextSlide();
                }
            } else {
                // Si no se alcanza el threshold, volver a la posición original
                updateCarousel();
            }
        }

        // Event listeners
        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                nextSlide();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                prevSlide();
            });
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                goToSlide(index);
            });
        });

        // Event listeners para touch/swipe (solo en dispositivos móviles)
        if (carousel) {
            carousel.addEventListener('touchstart', handleTouchStart, { passive: false });
            carousel.addEventListener('touchmove', handleTouchMove, { passive: false });
            carousel.addEventListener('touchend', handleTouchEnd, { passive: false });
        }
    });

    // Detalles accesibles de las tarjetas del portafolio
    (function() {
        const modal = document.getElementById('portfolioProjectModal');
        if (!modal) return;

        const title = document.getElementById('portfolioProjectTitle');
        const description = document.getElementById('portfolioProjectDescription');
        const tags = document.getElementById('portfolioProjectTags');
        const closeButton = modal.querySelector('[data-portfolio-close]');
        let lastFocusedElement = null;
        let previousBodyOverflow = '';

        function closePortfolioModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = previousBodyOverflow;
            if (lastFocusedElement) lastFocusedElement.focus();
        }

        document.addEventListener('click', function(event) {
            const target = event.target;
            const trigger = target instanceof Element ? target.closest('[data-portfolio-open]') : null;

            if (trigger) {
                lastFocusedElement = trigger;
                title.textContent = trigger.dataset.projectTitle || '';
                description.textContent = trigger.dataset.projectDescription || '';
                tags.textContent = '';
                (trigger.dataset.projectTags || '').split(' | ').filter(Boolean).forEach(function(tag) {
                    const element = document.createElement('span');
                    element.className = 'border border-slate-700 bg-slate-900 px-2.5 py-1 font-mono text-xs text-slate-300';
                    element.textContent = tag;
                    tags.appendChild(element);
                });
                previousBodyOverflow = document.body.style.overflow;
                document.body.style.overflow = 'hidden';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');
                closeButton.focus();
                return;
            }

            if (target instanceof Element && (target === modal || target.closest('[data-portfolio-close]'))) {
                closePortfolioModal();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                closePortfolioModal();
                return;
            }

            if (event.key === 'Tab' && !modal.classList.contains('hidden')) {
                const focusableElements = modal.querySelectorAll('a[href], button:not([disabled])');
                const firstElement = focusableElements[0];
                const lastElement = focusableElements[focusableElements.length - 1];

                if (event.shiftKey && document.activeElement === firstElement) {
                    event.preventDefault();
                    lastElement.focus();
                } else if (!event.shiftKey && document.activeElement === lastElement) {
                    event.preventDefault();
                    firstElement.focus();
                }
            }
        });
    })();

    (function initializeSocDashboard() {
        const dashboard = document.getElementById('home-soc-dashboard');
        if (!dashboard) return;

        const chartLines = Array.from(dashboard.querySelectorAll('[data-soc-line][data-soc-values]'));
        const eventCounter = dashboard.querySelector('[data-soc-event-count]');
        const feedTitle = dashboard.querySelector('[data-soc-feed-title]');
        const feedDetail = dashboard.querySelector('[data-soc-feed-detail]');
        const times = Array.from(dashboard.querySelectorAll('[data-soc-time]'));
        const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const demoEvents = [
            ['Correlación de eventos completada', 'Práctica controlada · regla DEMO-07'],
            ['Muestra sintética clasificada', 'Evento de demostración · LAB-NODE-02'],
            ['Regla de detección validada', 'Práctica controlada · regla DEMO-03'],
            ['Señal agregada a la simulación', 'Sin datos de sistemas externos']
        ];
        let currentEvent = 0;
        let totalEvents = Number.parseInt(eventCounter.textContent, 10) || 0;

        function updateChart(line) {
            const values = (line.getAttribute('data-soc-values') || '').split(',').map(Number).filter(Number.isFinite);
            if (values.length < 2) return;

            const previous = values[values.length - 1];
            const next = Math.max(12, Math.min(92, previous + Math.round(Math.random() * 22) - 11));
            values.shift();
            values.push(next);
            line.setAttribute('data-soc-values', values.join(','));

            const points = values.map(function(value, index) {
                const x = index * (400 / (values.length - 1));
                const y = 110 - value;
                return x.toFixed(1) + ',' + y.toFixed(1);
            }).join(' ');

            line.setAttribute('points', points);
            const area = line.parentElement.querySelector('[data-soc-area]');
            if (area) area.setAttribute('points', points + ' 400,120 0,120');
        }

        function updateTimes() {
            const now = Date.now();
            times.forEach(function(time, index) {
                time.textContent = new Date(now - (index * 7000)).toLocaleTimeString('es-MX', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
            });
        }

        updateTimes();
        window.setInterval(function() {
            if (!document.hidden) updateTimes();
        }, 1000);

        window.setInterval(function() {
            if (document.hidden) return;
            chartLines.forEach(updateChart);

            totalEvents += 1 + Math.round(Math.random() * 2);
            eventCounter.textContent = String(totalEvents).padStart(3, '0');

            const event = demoEvents[currentEvent % demoEvents.length];
            feedTitle.textContent = event[0];
            feedDetail.textContent = event[1];
            currentEvent += 1;
        }, reducedMotion ? 6000 : 2400);
    })();

    // JavaScript para filtros de tecnologías - SIMPLE
    function initTechFilters() {
        const filterButtons = document.querySelectorAll('.tech-filter-btn');
        const techCards = Array.from(document.querySelectorAll('.tech-card'));
        const toggleBtn = document.getElementById('tech-toggle-btn');
        const toggleText = document.getElementById('tech-toggle-text');
        let currentCategory = null; // Estado: sin filtro al inicio
        let showingAll = false; // Control del botón "Ver más"

        // Mostrar tecnologías inicialmente con límite según viewport
        function showInitialCards() {
            const baseLimit = 12;
            let shown = 0;

            techCards.forEach(card => {
                if (shown < baseLimit) {
                    card.style.display = 'block';
                    shown++;
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Ocultar todas las tecnologías
        function hideAllCards() {
            techCards.forEach(card => {
                card.style.display = 'none';
            });
        }

        // Mostrar tarjetas por categoría con límite según viewport
        function applyFilter(category) {
            const baseLimit = 12;
            const limit = showingAll ? Number.POSITIVE_INFINITY : baseLimit;
            let shown = 0; // contador para animación cuando no es "ver más"
            let totalMatches = 0;
            let matchIndex = 0; // índice absoluto de coincidencias para cascada al expandir

            techCards.forEach(card => {
                const matches = category === 'all' || card.getAttribute('data-category') === category;
                if (matches) totalMatches++;
                if (matches) {
                    matchIndex++;
                    if (shown < limit) {
                        card.style.display = 'block';

                        // Si estamos expandiendo (showingAll), sólo animar las NUEVAS tarjetas
                        if (showingAll && matchIndex <= baseLimit) {
                            // primeros baseLimit elementos ya estaban visibles: no reanimar
                        } else {
                            // animación con cascada
                            card.classList.remove('entering');
                            void card.offsetWidth; // reiniciar animación
                            const delayBaseIndex = showingAll ? Math.max(matchIndex - baseLimit - 1, 0) : shown;
                            const delayMs = Math.min(delayBaseIndex, 12) * 100;
                            card.style.animationDelay = `${delayMs}ms`;
                            card.classList.add('entering');
                            const borderFlashDurationMs = 2600;
                            setTimeout(() => {
                                card.classList.remove('entering');
                                card.style.animationDelay = '';
                            }, delayMs + borderFlashDurationMs + 150);
                        }

                        shown++;
                    } else {
                        card.style.display = 'none';
                    }
                } else {
                    card.style.display = 'none';
                }
            });

            // Mostrar/ocultar botón Ver más en función de resultados
            if (totalMatches > baseLimit) {
                toggleBtn.classList.remove('hidden');
                toggleText.textContent = showingAll ? 'Ver menos' : 'Ver más';
            } else {
                toggleBtn.classList.add('hidden');
            }
        }

        // Actualizar estilos de botones activos/inactivos
        function setActiveButton(button) {
            filterButtons.forEach(btn => {
                btn.classList.remove('active', 'bg-gradient-to-r', 'from-cyan-500', 'to-blue-600', 'text-white');
                btn.classList.add('bg-slate-700/50', 'text-slate-300');
            });
            if (button) {
                button.classList.add('active', 'bg-gradient-to-r', 'from-cyan-500', 'to-blue-600', 'text-white');
                button.classList.remove('bg-slate-700/50', 'text-slate-300');
            }
        }

        // Estado inicial: oculto todo sin botón activo
        hideAllCards();
        setActiveButton(null);
        if (toggleBtn) toggleBtn.classList.add('hidden');

        // Reaplicar límite al redimensionar
        window.addEventListener('resize', () => {
            if (currentCategory) applyFilter(currentCategory);
        });

        // Listeners de filtros con toggle y animación
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                const category = this.getAttribute('data-category');

                // animación de clic del botón
                this.classList.add('filter-burst');
                setTimeout(() => this.classList.remove('filter-burst'), 600);

                if (currentCategory === category) {
                    // Si clic en el mismo filtro: volver al estado inicial
                    currentCategory = null;
                    showInitialCards();
                    setActiveButton(null);
                    showingAll = false;
                    if (toggleBtn) toggleBtn.classList.add('hidden');
                    return;
                }

                // Activar nuevo filtro
                currentCategory = category;
                showingAll = false; // reiniciar al cambiar de filtro
                setActiveButton(this);
                applyFilter(category);
            });
        });

        // Toggle Ver más / Ver menos
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function() {
                if (!currentCategory) return;
                showingAll = !showingAll;
                applyFilter(currentCategory);
                // pequeño efecto
                this.classList.add('animate-bounce');
                setTimeout(() => this.classList.remove('animate-bounce'), 600);
            });
        }

        // Mostrar tecnologías inicialmente
        showInitialCards();
    }

    // Inicializar todas las funciones dinámicas
    initParallax();
    initCounters();
    initStaggerAnimations();
    initSmoothScroll();
    initTechFilters();

    // Añadir estilos CSS para la transición y efectos de neón
    const style = document.createElement('style');
    style.textContent = `
        #testimonial-card {
            transition: opacity 0.3s ease-in-out;
        }

        /* Animaciones de neón y efectos especiales */
        @keyframes shimmer {
            0% { transform: translateX(-100%) rotate(45deg); }
            100% { transform: translateX(200%) rotate(45deg); }
        }

        .animate-shimmer {
            animation: shimmer 2s infinite;
        }

        /* Efectos de gradiente animado para botones de neón */
        .neon-button-primary:hover {
            animation: neon-glow-primary 1.5s ease-in-out infinite alternate;
        }

        .neon-button-secondary:hover {
            animation: neon-glow-secondary 1.5s ease-in-out infinite alternate;
        }

        .neon-button-submit:hover {
            animation: neon-glow-submit 1.5s ease-in-out infinite alternate;
        }

        .neon-button-map:hover {
            animation: neon-glow-map 1.5s ease-in-out infinite alternate;
        }

        @keyframes neon-glow-primary {
            from {
                box-shadow: 0 0 20px rgba(34, 211, 238, 0.6), 0 0 40px rgba(34, 211, 238, 0.4), 0 0 60px rgba(34, 211, 238, 0.2);
            }
            to {
                box-shadow: 0 0 30px rgba(34, 211, 238, 0.8), 0 0 60px rgba(34, 211, 238, 0.6), 0 0 90px rgba(34, 211, 238, 0.4);
            }
        }

        @keyframes neon-glow-secondary {
            from {
                box-shadow: 0 0 25px rgba(34, 211, 238, 0.8), inset 0 0 15px rgba(34, 211, 238, 0.3);
            }
            to {
                box-shadow: 0 0 35px rgba(34, 211, 238, 1), inset 0 0 25px rgba(34, 211, 238, 0.5);
            }
        }

        @keyframes neon-glow-submit {
            from {
                box-shadow: 0 0 20px rgba(34, 211, 238, 0.6), 0 0 40px rgba(147, 51, 234, 0.4);
            }
            to {
                box-shadow: 0 0 30px rgba(34, 211, 238, 0.8), 0 0 60px rgba(147, 51, 234, 0.6);
            }
        }

        @keyframes neon-glow-map {
            from {
                box-shadow: 0 0 20px rgba(34, 197, 94, 0.6), 0 0 40px rgba(20, 184, 166, 0.4);
            }
            to {
                box-shadow: 0 0 30px rgba(34, 197, 94, 0.8), 0 0 60px rgba(20, 184, 166, 0.6);
            }
        }

        /* Efectos de partículas mejorados */
        .animate-ping {
            animation: ping 2s cubic-bezier(0, 0, 0.2, 1) infinite;
        }

        @keyframes ping {
            75%, 100% {
                transform: scale(2);
                opacity: 0;
            }
        }
        .client-dot.active {
            background-color: rgb(34 211 238); /* bg-cyan-400 */
        }
        .zoom-card {
            transition: all 0.3s;
            transform-origin: center;
            will-change: transform;
        }
        .zoom-card:hover {
            transform: scale(1.1);
            z-index: 10;
        }
        .services-grid {
            overflow: visible;
        }
        .services-grid .zoom-card {
            position: relative;
        }

        /* Animaciones avanzadas para partículas y efectos */
        @keyframes particleFloat {
            0% {
                opacity: 1;
                transform: translateY(0px) scale(1) rotate(0deg);
            }
            25% {
                opacity: 0.8;
                transform: translateY(-30px) scale(1.2) rotate(90deg);
            }
            50% {
                opacity: 0.6;
                transform: translateY(-60px) scale(1.4) rotate(180deg);
            }
            75% {
                opacity: 0.4;
                transform: translateY(-90px) scale(1.1) rotate(270deg);
            }
            100% {
                opacity: 0;
                transform: translateY(-120px) scale(0.3) rotate(360deg);
            }
        }

        @keyframes energyPulse {
            0% {
                width: 0;
                height: 0;
                opacity: 0.8;
            }
            25% {
                width: 100px;
                height: 100px;
                opacity: 0.6;
            }
            50% {
                width: 200px;
                height: 200px;
                opacity: 0.4;
            }
            75% {
                width: 300px;
                height: 300px;
                opacity: 0.2;
            }
            100% {
                width: 400px;
                height: 400px;
                opacity: 0;
            }
        }

        @keyframes techCardRise {
            0% {
                opacity: 0;
                transform: translateY(28px) scale(0.98);
                filter: blur(1px);
            }
            70% {
                opacity: 1;
                transform: translateY(-3px) scale(1.01);
                filter: blur(0);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
                filter: blur(0);
            }
        }

        @keyframes techCardFade {
            from {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
            to {
                opacity: 0;
                transform: translateY(10px) scale(0.98);
            }
        }

        @keyframes techCardBorderFlash {
            0% {
                box-shadow: 0 0 0 0 rgba(34, 211, 238, 0);
                border-color: rgba(34, 211, 238, 0.0);
            }
            40% {
                box-shadow: 0 0 24px 6px rgba(34, 211, 238, 0.35);
                border-color: rgba(34, 211, 238, 0.6);
            }
            80% {
                box-shadow: 0 0 14px 3px rgba(34, 211, 238, 0.20);
                border-color: rgba(34, 211, 238, 0.35);
            }
            100% {
                box-shadow: 0 8px 24px rgba(14, 165, 233, 0.15);
                border-color: rgba(255, 255, 255, 0.1);
            }
        }

        /* Efectos específicos por categoría */
        .tech-card-ai-ml {
            background: linear-gradient(135deg, rgba(255, 107, 107, 0.15) 0%, rgba(255, 193, 7, 0.15) 50%, rgba(255, 107, 107, 0.1) 100%);
            border-color: rgba(255, 107, 107, 0.4);
            box-shadow: 0 8px 32px rgba(255, 107, 107, 0.2);
        }

        .tech-card-ai-ml:hover {
            box-shadow: 0 20px 60px rgba(255, 107, 107, 0.4), 0 0 40px rgba(255, 107, 107, 0.3);
            border-color: rgba(255, 107, 107, 0.6);
        }

        .tech-card-development {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(147, 51, 234, 0.15) 50%, rgba(59, 130, 246, 0.1) 100%);
            border-color: rgba(59, 130, 246, 0.4);
            box-shadow: 0 8px 32px rgba(59, 130, 246, 0.2);
        }

        .tech-card-development:hover {
            box-shadow: 0 20px 60px rgba(59, 130, 246, 0.4), 0 0 40px rgba(59, 130, 246, 0.3);
            border-color: rgba(59, 130, 246, 0.6);
        }

        .tech-card-frameworks {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.15) 0%, rgba(6, 182, 212, 0.15) 50%, rgba(34, 197, 94, 0.1) 100%);
            border-color: rgba(34, 197, 94, 0.4);
            box-shadow: 0 8px 32px rgba(34, 197, 94, 0.2);
        }

        .tech-card-frameworks:hover {
            box-shadow: 0 20px 60px rgba(34, 197, 94, 0.4), 0 0 40px rgba(34, 197, 94, 0.3);
            border-color: rgba(34, 197, 94, 0.6);
        }

        .tech-card-security {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(251, 146, 60, 0.15) 50%, rgba(239, 68, 68, 0.1) 100%);
            border-color: rgba(239, 68, 68, 0.4);
            box-shadow: 0 8px 32px rgba(239, 68, 68, 0.2);
        }

        .tech-card-security:hover {
            box-shadow: 0 20px 60px rgba(239, 68, 68, 0.4), 0 0 40px rgba(239, 68, 68, 0.3);
            border-color: rgba(239, 68, 68, 0.6);
        }

        .tech-card-mobile {
            background: linear-gradient(135deg, rgba(168, 85, 247, 0.15) 0%, rgba(236, 72, 153, 0.15) 50%, rgba(168, 85, 247, 0.1) 100%);
            border-color: rgba(168, 85, 247, 0.4);
            box-shadow: 0 8px 32px rgba(168, 85, 247, 0.2);
        }

        .tech-card-mobile:hover {
            box-shadow: 0 20px 60px rgba(168, 85, 247, 0.4), 0 0 40px rgba(168, 85, 247, 0.3);
            border-color: rgba(168, 85, 247, 0.6);
        }

        /* Efectos de ondas de energía */
        .energy-wave {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            z-index: 10;
        }

        /* Efectos de rotación 3D mejorados */
        .tech-card {
            transform-style: preserve-3d;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            perspective: 1000px;
        }

        .tech-card:hover {
            transform: perspective(1000px) rotateX(5deg) rotateY(5deg) scale(1.05) translateZ(10px);
        }

        /* Efectos de partículas flotantes */
        .tech-particle {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 1000;
        }

        /* Animación de entrada desde abajo + destello azul */
        .tech-card.entering {
            animation: techCardRise 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards,
                       techCardBorderFlash 2.6s ease-out forwards;
            filter: drop-shadow(0 8px 24px rgba(14, 165, 233, 0.15));
        }

        .tech-card.exiting {
            animation: techCardFade 0.4s ease forwards;
        }

        /* Efectos de hover con ondas de energía */
        .tech-card:hover .tech-icon {
            animation: techIconFloat 2s ease-in-out infinite;
        }

        @keyframes techIconFloat {
            0%, 100% {
                transform: translateY(0px) rotate(0deg) scale(1);
            }
            25% {
                transform: translateY(-5px) rotate(2deg) scale(1.05);
            }
            50% {
                transform: translateY(-10px) rotate(5deg) scale(1.1);
            }
            75% {
                transform: translateY(-5px) rotate(2deg) scale(1.05);
            }
        }

        /* Efectos de brillo dinámico */
        .tech-card::after {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, transparent, rgba(6, 182, 212, 0.5), transparent, rgba(147, 51, 234, 0.5), transparent);
            border-radius: inherit;
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
        }

        .tech-card:hover::after {
            opacity: 1;
            animation: borderGlow 3s ease-in-out infinite;
        }

        @keyframes borderGlow {
            0%, 100% {
                background: linear-gradient(45deg, transparent, rgba(6, 182, 212, 0.5), transparent);
            }
            25% {
                background: linear-gradient(45deg, transparent, rgba(147, 51, 234, 0.5), transparent);
            }
            50% {
                background: linear-gradient(45deg, transparent, rgba(236, 72, 153, 0.5), transparent);
            }
            75% {
                background: linear-gradient(45deg, transparent, rgba(34, 197, 94, 0.5), transparent);
            }
        }

        /* Efectos de botones de filtro mejorados */
        .tech-filter-btn {
            position: relative;
            overflow: hidden;
            transform-style: preserve-3d;
        }

        .tech-filter-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .tech-filter-btn:hover::before {
            left: 100%;
        }

        .tech-filter-btn.active {
            position: relative;
            overflow: hidden;
        }

        .tech-filter-btn.active::after {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #06b6d4, #3b82f6, #8b5cf6, #ec4899, #06b6d4);
            background-size: 400% 400%;
            border-radius: inherit;
            opacity: 0.8;
            z-index: -1;
            animation: gradientShift 3s ease infinite;
        }

        @keyframes gradientShift {
            0%, 100% {
                background-position: 0% 50%;
            }
            25% {
                background-position: 50% 0%;
            }
            50% {
                background-position: 100% 50%;
            }
            75% {
                background-position: 50% 100%;
            }
        }

        /* Efectos de hover mejorados para tarjetas de tecnología */
        .tech-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, transparent 50%, rgba(255, 255, 255, 0.05) 100%);
            border-radius: inherit;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .tech-card:hover::before {
            opacity: 1;
        }

        /* Responsive para la sección de tecnologías */
        @media (max-width: 768px) {
            .tech-card {
                padding: 1rem;
            }

            .tech-card .w-16 {
                width: 3rem;
                height: 3rem;
            }

            .tech-card img {
                width: 1.5rem;
                height: 1.5rem;
            }

            /* Reducir efectos en móvil para mejor rendimiento */
            .tech-card:hover {
                transform: scale(1.05);
            }

            .tech-particle {
                display: none; /* Ocultar partículas en móvil */
            }

            .energy-wave {
                display: none; /* Ocultar ondas de energía en móvil */
            }

            /* Simplificar animaciones en móvil */
            @keyframes particleFloat {
                0% {
                    opacity: 1;
                    transform: translateY(0px) scale(1);
                }
                100% {
                    opacity: 0;
                    transform: translateY(-50px) scale(0.5);
                }
            }

            @keyframes energyPulse {
                0% {
                    width: 0;
                    height: 0;
                    opacity: 0.6;
                }
                100% {
                    width: 200px;
                    height: 200px;
                    opacity: 0;
                }
            }
        }

        /* Estilos específicos para botones de navegación escritorio en testimonial */
        #prev-btn, #next-btn {
            -webkit-tap-highlight-color: transparent;
            touch-action: manipulation;
            user-select: none;
        }

        #prev-btn:active {
            transform: translateY(-50%) scale(0.95);
            background-color: rgba(51, 65, 85, 0.95);
        }

        #next-btn:active {
            transform: translateY(-50%) scale(0.95);
            background-color: rgba(51, 65, 85, 0.95);
        }

        /* Mejoras de accesibilidad para escritorio */
        @media (min-width: 640px) {
            #prev-btn, #next-btn {
                min-width: 48px;
                min-height: 48px;
            }
            
            #prev-btn:hover {
                background-color: rgba(51, 65, 85, 0.9);
                transform: translateY(-50%) scale(1.05);
            }

            #next-btn:hover {
                background-color: rgba(51, 65, 85, 0.9);
                transform: translateY(-50%) scale(1.05);
            }
        }
    `;
    document.head.appendChild(style);
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('contactFormModal');
        const modalDialog = modal && modal.querySelector('[role="dialog"]');
        const launcher = document.getElementById('contactModalLauncher');
        const mainContent = modal && modal.closest('main');
        if (!modal || !modalDialog) return;

        let previousFocus = null;
        let previousBodyOverflow = '';
        let previousMainZIndex = '';

        function openContactModal() {
            if (!modal.hidden) return;
            previousFocus = document.activeElement;
            previousBodyOverflow = document.body.style.overflow;
            previousMainZIndex = mainContent ? mainContent.style.zIndex : '';
            modal.hidden = false;
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            if (mainContent) mainContent.style.zIndex = '1000';
            if (launcher) launcher.setAttribute('aria-expanded', 'true');
            const firstField = modal.querySelector('#nombre');
            if (firstField) firstField.focus();
        }

        function closeContactModal() {
            if (modal.hidden) return;
            modal.hidden = true;
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = previousBodyOverflow;
            if (mainContent) mainContent.style.zIndex = previousMainZIndex;
            if (launcher) launcher.setAttribute('aria-expanded', 'false');
            if (previousFocus && previousFocus.isConnected) {
                previousFocus.focus();
            } else if (launcher) {
                launcher.focus();
            }
        }

        document.querySelectorAll('[data-contact-open]').forEach(function (trigger) {
            trigger.addEventListener('click', function (event) {
                if (trigger.tagName === 'A') event.preventDefault();
                openContactModal();
            });
        });

        modal.addEventListener('click', function (event) {
            if (event.target === modal || event.target.closest('[data-contact-close]')) {
                closeContactModal();
            }
        });

        modal.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                event.preventDefault();
                closeContactModal();
                return;
            }
            if (event.key !== 'Tab') return;

            const focusableElements = Array.from(modal.querySelectorAll(
                'a[href], button:not(:disabled), input:not(:disabled), select:not(:disabled), textarea:not(:disabled), [tabindex]:not([tabindex="-1"])'
            )).filter(function (element) {
                return element.getClientRects().length > 0;
            });
            if (!focusableElements.length) return;

            const firstElement = focusableElements[0];
            const lastElement = focusableElements[focusableElements.length - 1];
            if (event.shiftKey && document.activeElement === firstElement) {
                event.preventDefault();
                lastElement.focus();
            } else if (!event.shiftKey && document.activeElement === lastElement) {
                event.preventDefault();
                firstElement.focus();
            }
        });

        const form = document.getElementById('contactForm');
        if (!form || !form.closest('#home-contact')) return;

        const fields = Array.from(form.querySelectorAll('input:not([type="hidden"]), select, textarea'));
        const output = document.getElementById('contactConsoleOutput');
        const messageField = document.getElementById('mensaje');
        const characterCount = form.querySelector('.character-count');
        const submitButton = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const loadingText = document.getElementById('loadingText');
        const successText = document.getElementById('successText');
        const fieldLabels = {
            nombre: 'Nombre completo',
            empresa: 'Empresa',
            email: 'Correo electrónico',
            telefono: 'Teléfono',
            asunto: 'Asunto',
            servicio: 'Servicio de interés',
            mensaje: 'Mensaje',
            privacidad: 'Política de privacidad'
        };

        function announce(message, state) {
            if (!output) return;
            output.classList.toggle('is-error', state === 'error');
            output.classList.toggle('is-success', state === 'success');
            output.textContent = '';
            const prompt = document.createElement('span');
            prompt.className = 'home-cli-prompt';
            prompt.textContent = 'nssec@academy:~$';
            output.append(prompt, document.createTextNode(' ' + message));
        }

        function validateValue(field) {
            const value = field.type === 'checkbox' ? field.checked : field.value.trim();

            switch (field.name) {
                case 'nombre':
                    return value.length >= 2 && value.length <= 255
                        ? { valid: true }
                        : { valid: false, message: 'Escribe tu nombre (mínimo 2 caracteres).' };
                case 'empresa':
                    return value.length <= 255
                        ? { valid: true }
                        : { valid: false, message: 'La empresa no puede superar 255 caracteres.' };
                case 'email':
                    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) && value.length <= 255
                        ? { valid: true }
                        : { valid: false, message: 'Ingresa un correo electrónico válido.' };
                case 'telefono': {
                    const digits = value.replace(/\D/g, '');
                    return !value || (digits.length >= 10 && digits.length <= 15)
                        ? { valid: true }
                        : { valid: false, message: 'Ingresa un teléfono de 10 a 15 dígitos o déjalo vacío.' };
                }
                case 'asunto':
                    return value
                        ? { valid: true }
                        : { valid: false, message: 'Selecciona un asunto.' };
                case 'mensaje':
                    return value.length >= 10 && value.length <= 500
                        ? { valid: true }
                        : { valid: false, message: 'Escribe entre 10 y 500 caracteres.' };
                case 'privacidad':
                    return value
                        ? { valid: true }
                        : { valid: false, message: 'Debes aceptar la política de privacidad.' };
                default:
                    return { valid: true };
            }
        }

        function validateField(field, showFeedback) {
            const result = validateValue(field);
            const fieldContainer = field.closest('.console-field, .home-cli-privacy');
            const invalidFeedback = fieldContainer && fieldContainer.querySelector('.invalid-feedback');
            const validFeedback = fieldContainer && fieldContainer.querySelector('.valid-feedback');
            const hasValue = field.type === 'checkbox' ? field.checked : Boolean(field.value.trim());

            field.classList.toggle('is-invalid', !result.valid);
            field.classList.toggle('is-valid', result.valid && hasValue);
            field.setAttribute('aria-invalid', result.valid ? 'false' : 'true');

            if (invalidFeedback) {
                invalidFeedback.textContent = result.message || '';
                invalidFeedback.classList.toggle('hidden', result.valid || !showFeedback);
            }
            if (validFeedback) {
                validFeedback.classList.toggle('hidden', !result.valid || !hasValue || !showFeedback);
            }

            return result;
        }

        function advanceFrom(field) {
            const result = validateField(field, true);
            if (!result.valid) {
                announce(result.message, 'error');
                field.focus();
                return;
            }

            const currentIndex = fields.indexOf(field);
            const nextField = fields[currentIndex + 1];
            if (nextField) {
                announce(
                    fieldLabels[field.name] + ' validado. Siguiente: ' + fieldLabels[nextField.name] + '.',
                    'success'
                );
                nextField.focus();
                nextField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            announce('Todos los campos están listos. Pulsa Enter para enviar el mensaje.', 'success');
            submitButton.focus();
        }

        fields.forEach(function (field) {
            field.addEventListener('blur', function () {
                field.dataset.touched = 'true';
                validateField(field, true);
            });

            field.addEventListener('input', function () {
                if (field === messageField && characterCount) {
                    characterCount.textContent = field.value.length + ' / 500 caracteres';
                }
                if (field.dataset.touched === 'true') validateField(field, true);
            });

            field.addEventListener('change', function () {
                field.dataset.touched = 'true';
                validateField(field, true);
            });

            field.addEventListener('keydown', function (event) {
                if (event.key !== 'Enter' || event.isComposing) return;
                if (field.tagName === 'TEXTAREA' && event.shiftKey) return;

                event.preventDefault();
                if (field.type === 'checkbox') field.checked = !field.checked;
                field.dataset.touched = 'true';
                advanceFrom(field);
            });
        });

        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            const invalidField = fields.find(function (field) {
                field.dataset.touched = 'true';
                return !validateField(field, true).valid;
            });
            if (invalidField) {
                announce(validateValue(invalidField).message, 'error');
                invalidField.focus();
                invalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            submitButton.disabled = true;
            submitText.classList.add('hidden');
            successText.classList.add('hidden');
            loadingText.classList.remove('hidden');
            announce('Enviando mensaje...', '');
            let submissionSucceeded = false;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new FormData(form)
                });
                const data = await response.json();

                if (!response.ok) {
                    const errors = data.errors || {};
                    const firstErrorField = fields.find(function (field) {
                        return Object.prototype.hasOwnProperty.call(errors, field.name);
                    });
                    if (firstErrorField) {
                        const fieldContainer = firstErrorField.closest('.console-field, .home-cli-privacy');
                        const invalidFeedback = fieldContainer && fieldContainer.querySelector('.invalid-feedback');
                        firstErrorField.classList.add('is-invalid');
                        if (invalidFeedback) {
                            invalidFeedback.textContent = errors[firstErrorField.name][0];
                            invalidFeedback.classList.remove('hidden');
                        }
                        firstErrorField.focus();
                    }
                    announce(data.message || 'No se pudo enviar. Revisa los campos marcados.', 'error');
                    return;
                }

                form.reset();
                fields.forEach(function (field) {
                    field.classList.remove('is-valid', 'is-invalid');
                    field.removeAttribute('aria-invalid');
                    field.dataset.touched = 'false';
                    const fieldContainer = field.closest('.console-field, .home-cli-privacy');
                    if (fieldContainer) {
                        fieldContainer.querySelectorAll('.invalid-feedback, .valid-feedback').forEach(function (feedback) {
                            feedback.classList.add('hidden');
                            feedback.textContent = feedback.classList.contains('invalid-feedback') ? '' : feedback.textContent;
                        });
                    }
                });
                if (characterCount) characterCount.textContent = '0 / 500 caracteres';
                successText.classList.remove('hidden');
                submissionSucceeded = true;
                announce(data.message || 'Mensaje enviado correctamente. Gracias por contactarnos.', 'success');
            } catch (error) {
                console.error('Error al enviar el formulario de contacto:', error);
                announce('No se pudo conectar con el servidor. Intenta nuevamente.', 'error');
            } finally {
                submitButton.disabled = false;
                loadingText.classList.add('hidden');
                if (submissionSucceeded) {
                    setTimeout(function () {
                        successText.classList.add('hidden');
                        submitText.classList.remove('hidden');
                    }, 2500);
                } else {
                    submitText.classList.remove('hidden');
                }
            }
        });
    });
</script>
@endsection
