<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PRHIMA - Autoridade Global em Terceirização</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        prhima: {
                            navy: '#0f172a', // Slate 900
                            gold: '#d97706', // Amber 600
                            lightGold: '#fbbf24', // Amber 400
                            blue: '#1e3a8a', // Blue 900
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans antialiased text-slate-800 bg-slate-50">

    <!-- Header -->
    <header class="fixed w-full z-50 bg-white/95 backdrop-blur-sm shadow-sm border-b border-slate-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center self-center">
                    <a href="/" class="flex items-center">
                        <img src="{{ asset('logo2.webp') }}" alt="PRHIMA Logo" class="h-10 md:h-12 w-auto object-contain">
                    </a>
                </div>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex space-x-8 items-center">
                    <a href="#solucao" class="text-sm font-medium text-slate-600 hover:text-prhima-navy transition-colors">A Solução</a>
                    <a href="#processo" class="text-sm font-medium text-slate-600 hover:text-prhima-navy transition-colors">Processo</a>
                    <a href="#segmentos" class="text-sm font-medium text-slate-600 hover:text-prhima-navy transition-colors">Segmentos</a>
                    <a href="#transparencia" class="text-sm font-medium text-slate-600 hover:text-prhima-navy transition-colors">Compliance</a>
                </nav>

                <!-- Language Selector & CTA -->
                <div class="hidden md:flex items-center gap-6">
                    <!-- Language Dropdown -->
                    <div class="relative group">
                        <button class="flex items-center text-sm font-medium text-slate-600 hover:text-prhima-navy focus:outline-none transition-colors">
                            <svg class="w-5 h-5 mr-1.5 text-slate-400 group-hover:text-prhima-gold transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                            <span id="current-lang-label">Idioma</span>
                            <svg class="w-3.5 h-3.5 ml-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div class="absolute right-0 top-full pt-2 w-32 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 transform group-hover:translate-y-0 translate-y-2">
                            <div class="bg-white rounded-lg shadow-xl border border-slate-100 overflow-hidden ring-1 ring-black ring-opacity-5">
                                <button onclick="changeLanguage('pt')" class="block w-full text-left px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-prhima-navy transition-colors">Português</button>
                                <button onclick="changeLanguage('en')" class="block w-full text-left px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-prhima-navy transition-colors">English</button>
                                <button onclick="changeLanguage('es')" class="block w-full text-left px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-prhima-navy transition-colors">Español</button>
                            </div>
                        </div>
                    </div>

                    <a href="#contato" class="inline-flex items-center px-6 py-3 border border-transparent text-sm font-bold rounded-lg shadow-sm text-white bg-prhima-navy hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-prhima-navy transition-all duration-200 transform hover:-translate-y-0.5">
                        Solicitar Proposta
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button type="button" class="text-slate-500 hover:text-slate-700 focus:outline-none p-2" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-slate-100">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="#solucao" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-prhima-navy hover:bg-slate-50">A Solução</a>
                <a href="#processo" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-prhima-navy hover:bg-slate-50">Processo</a>
                <a href="#segmentos" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-prhima-navy hover:bg-slate-50">Segmentos</a>
                <a href="#transparencia" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-prhima-navy hover:bg-slate-50">Compliance</a>
                
                <div class="border-t border-slate-100 my-2 pt-2 pb-2">
                    <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Idioma</p>
                    <div class="flex space-x-4 px-3">
                        <button onclick="changeLanguage('pt')" class="text-prhima-navy font-bold text-sm">PT</button>
                        <button onclick="changeLanguage('en')" class="text-slate-500 font-medium text-sm">EN</button>
                        <button onclick="changeLanguage('es')" class="text-slate-500 font-medium text-sm">ES</button>
                    </div>
                </div>

                <a href="#contato" class="block w-full text-center mt-4 px-5 py-3 rounded-md font-bold text-white bg-prhima-navy">Solicitar Proposta</a>
            </div>
        </div>
        
        <!-- Google Translate Scripts -->
        <div id="google_translate_element" class="hidden"></div>
        <script type="text/javascript">
            function googleTranslateElementInit() {
                new google.translate.TranslateElement({pageLanguage: 'pt', includedLanguages: 'en,es,pt', autoDisplay: false}, 'google_translate_element');
            }
            
            function changeLanguage(lang) {
                var selectField = document.querySelector('.goog-te-combo');
                if(selectField) {
                    selectField.value = lang; 
                    selectField.dispatchEvent(new Event('change'));
                } else {
                    var date = new Date();
                    date.setTime(date.getTime() + (30 * 24 * 60 * 60 * 1000));
                    document.cookie = "googtrans=/pt/" + lang + "; expires=" + date.toUTCString() + "; path=/";
                    location.reload();
                }
            }
        </script>
        <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    </header>

    <!-- Hero Section -->
    <section class="relative bg-prhima-navy pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <svg class="h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <path d="M0 100 C 20 0 50 0 100 100 Z" fill="white" />
            </svg>
        </div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center px-4 py-1.5 rounded-full border border-prhima-gold/30 bg-prhima-gold/10 text-prhima-lightGold text-sm font-semibold mb-8 animate-fade-in-up">
                <span class="mr-2">🏆</span> Autoridade Global em Terceirização
            </div>
            
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold text-white tracking-tight mb-8 leading-tight">
                Não alugamos pessoas. <br class="hidden md:block" />
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-prhima-lightGold to-prhima-gold">
                    Nós assumimos o risco por você.
                </span>
            </h1>
            
            <p class="mt-4 max-w-2xl mx-auto text-xl text-slate-300 mb-10 leading-relaxed">
                17 anos de expertise, blindagem jurídica total e continuidade operacional garantida para sua empresa focar no que importa.
            </p>
            
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#contato" class="inline-flex justify-center items-center px-8 py-4 border border-transparent text-base font-bold rounded-lg text-prhima-navy bg-prhima-lightGold hover:bg-white transition-all duration-200 transform hover:scale-105 shadow-[0_0_20px_rgba(251,191,36,0.3)]">
                    Inicie sua Blindagem Agora
                    <svg class="ml-2 -mr-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
                <a href="#dor" class="inline-flex justify-center items-center px-8 py-4 border border-slate-600 text-base font-medium rounded-lg text-white hover:bg-white/5 transition-colors">
                    Entenda o Risco
                </a>
            </div>
        </div>
    </section>

    <!-- A Dor (O Risco Oculto) -->
    <section id="dor" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-base font-bold text-prhima-gold uppercase tracking-wider">O Cenário Atual</h2>
                <p class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">
                    O maior risco não é operacional. <br>
                    <span class="text-red-600">É trabalhista e previdenciário.</span>
                </p>
                <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-600">
                    A terceirização tradicional deixa sua empresa exposta a passivos que podem comprometer anos de lucro.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Card 1 -->
                <div class="group relative p-8 bg-slate-50 rounded-2xl border border-slate-100 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-20 h-20 bg-red-50 rounded-full blur-2xl opacity-50 group-hover:opacity-100 transition-opacity"></div>
                    <div class="w-14 h-14 bg-red-100 rounded-xl flex items-center justify-center mb-6 text-red-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Ações Trabalhistas</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Quando a terceirizada falha, a conta chega para você. A responsabilidade subsidiária é o pesadelo do gestor.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="group relative p-8 bg-slate-50 rounded-2xl border border-slate-100 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                    <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center mb-6 text-orange-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Multas Previdenciárias</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Irregularidades no recolhimento de impostos da terceirizada geram passivos ocultos para sua empresa.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="group relative p-8 bg-slate-50 rounded-2xl border border-slate-100 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                    <div class="w-14 h-14 bg-slate-200 rounded-xl flex items-center justify-center mb-6 text-slate-700">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Responsabilidade Solidária</h3>
                    <p class="text-slate-600 leading-relaxed">
                        A lei não perdoa: se a terceirizada quebrar, sua empresa assume todos os encargos trabalhistas.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- A Solução (Seguros e Diferenciais) -->
    <section id="solucao" class="py-20 bg-slate-900 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden opacity-20 pointer-events-none">
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-prhima-gold blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 rounded-full bg-blue-900 blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-base font-bold text-prhima-lightGold uppercase tracking-wider">Metodologia Exclusiva</h2>
                <p class="mt-2 text-3xl font-extrabold text-white sm:text-4xl">
                    Blindagem Jurídica & Excelência Operacional
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left: Tripla Proteção -->
                <div>
                    <h3 class="text-2xl font-bold text-white mb-8 border-l-4 border-prhima-gold pl-4">
                        A Tripla Proteção PRHIMA
                    </h3>
                    <ul class="space-y-6">
                        <li class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-500/20 flex items-center justify-center mt-1">
                                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-bold text-white">Seguro de Responsabilidade Civil</h4>
                                <p class="text-slate-400">Cobertura completa para danos materiais e corporais involuntários.</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-500/20 flex items-center justify-center mt-1">
                                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-bold text-white">Seguro Garantia Contratual</h4>
                                <p class="text-slate-400">Assegura o cumprimento fiel de todas as obrigações contratuais.</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-500/20 flex items-center justify-center mt-1">
                                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-bold text-white">Cliente como Beneficiário</h4>
                                <p class="text-slate-400">Você figura diretamente na apólice, garantindo acesso imediato à proteção.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Right: Garantia Operacional Card -->
                <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl p-8 border border-slate-700 shadow-2xl relative">
                    <div class="absolute -top-4 -right-4 bg-prhima-gold text-prhima-navy font-bold px-4 py-1 rounded-full text-sm shadow-lg">
                        DIFERENCIAL
                    </div>
                    <div class="text-center">
                        <div class="mx-auto w-16 h-16 bg-slate-700/50 rounded-full flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-prhima-lightGold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-2">Garantia Operacional 24h</h3>
                        <p class="text-slate-400 mb-6">
                            Absenteísmo zero. Substituição de qualquer colaborador em até 24 horas, sem perguntas, sem custos adicionais.
                        </p>
                        <div class="w-full bg-slate-700 rounded-full h-2.5 dark:bg-slate-700 mb-2">
                            <div class="bg-prhima-gold h-2.5 rounded-full" style="width: 100%"></div>
                        </div>
                        <p class="text-xs text-slate-500 uppercase tracking-wide">Continuidade Garantida</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- NEW SECTION: Processo de Contratação Blindado -->
    <section id="processo" class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-base font-bold text-prhima-gold uppercase tracking-wider">Passo a Passo</h2>
                <p class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">
                    Processo de Contratação Blindado
                </p>
            </div>

            <div class="relative">
                <!-- Line -->
                <div class="hidden md:block absolute top-1/2 left-0 w-full h-1 bg-slate-200 -translate-y-1/2 z-0"></div>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative z-10">
                    <!-- Step 1 -->
                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-100 text-center relative group hover:border-prhima-navy transition-colors">
                        <div class="w-12 h-12 mx-auto bg-prhima-navy text-white rounded-full flex items-center justify-center text-xl font-bold mb-4 ring-4 ring-slate-50">1</div>
                        <h3 class="font-bold text-lg text-slate-800 mb-2">Diagnóstico</h3>
                        <p class="text-sm text-slate-600">Análise profunda do perfil da operação e necessidades específicas.</p>
                    </div>

                    <!-- Step 2 -->
                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-100 text-center relative group hover:border-prhima-navy transition-colors">
                        <div class="w-12 h-12 mx-auto bg-prhima-navy text-white rounded-full flex items-center justify-center text-xl font-bold mb-4 ring-4 ring-slate-50">2</div>
                        <h3 class="font-bold text-lg text-slate-800 mb-2">Contrato Blindado</h3>
                        <p class="text-sm text-slate-600">Elaboração de minuta com segurança jurídica total desde a origem.</p>
                    </div>

                    <!-- Step 3 -->
                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-100 text-center relative group hover:border-prhima-navy transition-colors">
                        <div class="w-12 h-12 mx-auto bg-prhima-gold text-white rounded-full flex items-center justify-center text-xl font-bold mb-4 ring-4 ring-slate-50">3</div>
                        <h3 class="font-bold text-lg text-slate-800 mb-2">Implantação Técnica</h3>
                        <p class="text-sm text-slate-600">Validação rigorosa de documentação *antes* do início das atividades.</p>
                    </div>

                    <!-- Step 4 -->
                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-100 text-center relative group hover:border-prhima-navy transition-colors">
                        <div class="w-12 h-12 mx-auto bg-prhima-navy text-white rounded-full flex items-center justify-center text-xl font-bold mb-4 ring-4 ring-slate-50">4</div>
                        <h3 class="font-bold text-lg text-slate-800 mb-2">Início da Operação</h3>
                        <p class="text-sm text-slate-600">Garantia de continuidade e monitoramento constante.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- NEW SECTION: Transparência Total & Compliance -->
    <section id="transparencia" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-base font-bold text-prhima-gold uppercase tracking-wider">Compliance</h2>
                <p class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">
                    Confiança se constrói com provas, não promessas.
                </p>
                <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-600">
                    Mensalmente, entregamos um "Kit de Transparência" completo para sua auditoria.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Item 1 -->
                <div class="flex flex-col items-center p-6 bg-slate-50 rounded-xl border border-slate-100 hover:shadow-lg transition-all">
                    <svg class="w-10 h-10 text-prhima-blue mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <h3 class="font-bold text-slate-900 text-center">Relatórios Gerenciais</h3>
                    <p class="text-xs text-slate-500 text-center mt-2">KPIs e Dashboard Operacional</p>
                </div>
                <!-- Item 2 -->
                <div class="flex flex-col items-center p-6 bg-slate-50 rounded-xl border border-slate-100 hover:shadow-lg transition-all">
                    <svg class="w-10 h-10 text-prhima-blue mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <h3 class="font-bold text-slate-900 text-center">Comprovantes Salariais</h3>
                    <p class="text-xs text-slate-500 text-center mt-2">Auditoria aberta de benefícios</p>
                </div>
                <!-- Item 3 -->
                <div class="flex flex-col items-center p-6 bg-slate-50 rounded-xl border border-slate-100 hover:shadow-lg transition-all">
                    <svg class="w-10 h-10 text-prhima-blue mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <h3 class="font-bold text-slate-900 text-center">Guias Pagas</h3>
                    <p class="text-xs text-slate-500 text-center mt-2">FGTS e INSS em dia</p>
                </div>
                <!-- Item 4 -->
                <div class="flex flex-col items-center p-6 bg-slate-50 rounded-xl border border-slate-100 hover:shadow-lg transition-all">
                    <svg class="w-10 h-10 text-prhima-blue mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <h3 class="font-bold text-slate-900 text-center">Certidões Negativas</h3>
                    <p class="text-xs text-slate-500 text-center mt-2">Regularidade fiscal comprovada</p>
                </div>
            </div>
        </div>
    </section>

    <!-- NEW SECTION: Soluções por Setor (Improved) -->
    <section id="segmentos" class="py-20 bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-extrabold text-white">Soluções que Resolvem Dores Reais</h2>
                <p class="mt-4 text-slate-400">Expertise adaptada à realidade crítica de cada setor.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card Indústria -->
                <div class="bg-slate-800 rounded-xl p-8 border border-slate-700 hover:border-prhima-gold transition-colors group">
                    <div class="flex items-center mb-6">
                        <div class="p-3 bg-slate-700 rounded-lg group-hover:bg-prhima-gold/20 transition-colors">
                            <svg class="w-8 h-8 text-prhima-lightGold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                        </div>
                        <h3 class="ml-4 text-xl font-bold text-white">Indústria</h3>
                    </div>
                    <div class="space-y-4">
                        <div class="bg-red-900/20 p-3 rounded border-l-2 border-red-500">
                            <p class="text-xs text-red-400 font-bold uppercase mb-1">O Problema</p>
                            <p class="text-sm text-slate-300">Parada de linha e quebra de turno por falta de pessoal.</p>
                        </div>
                        <div class="bg-green-900/20 p-3 rounded border-l-2 border-green-500">
                            <p class="text-xs text-green-400 font-bold uppercase mb-1">A Solução PRHIMA</p>
                            <p class="text-sm text-slate-300">Profissional reserva imediato e gestão de turnos ininterrupta.</p>
                        </div>
                    </div>
                </div>

                <!-- Card Condomínios -->
                <div class="bg-slate-800 rounded-xl p-8 border border-slate-700 hover:border-prhima-gold transition-colors group">
                    <div class="flex items-center mb-6">
                        <div class="p-3 bg-slate-700 rounded-lg group-hover:bg-prhima-gold/20 transition-colors">
                            <svg class="w-8 h-8 text-prhima-lightGold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <h3 class="ml-4 text-xl font-bold text-white">Condomínios</h3>
                    </div>
                    <div class="space-y-4">
                        <div class="bg-red-900/20 p-3 rounded border-l-2 border-red-500">
                            <p class="text-xs text-red-400 font-bold uppercase mb-1">O Problema</p>
                            <p class="text-sm text-slate-300">Síndico exposto juridicamente a passivos trabalhistas.</p>
                        </div>
                        <div class="bg-green-900/20 p-3 rounded border-l-2 border-green-500">
                            <p class="text-xs text-green-400 font-bold uppercase mb-1">A Solução PRHIMA</p>
                            <p class="text-sm text-slate-300">Blindagem total para a administração e síndico.</p>
                        </div>
                    </div>
                </div>

                <!-- Card Logística -->
                <div class="bg-slate-800 rounded-xl p-8 border border-slate-700 hover:border-prhima-gold transition-colors group">
                    <div class="flex items-center mb-6">
                        <div class="p-3 bg-slate-700 rounded-lg group-hover:bg-prhima-gold/20 transition-colors">
                            <svg class="w-8 h-8 text-prhima-lightGold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <h3 class="ml-4 text-xl font-bold text-white">Logística</h3>
                    </div>
                    <div class="space-y-4">
                        <div class="bg-red-900/20 p-3 rounded border-l-2 border-red-500">
                            <p class="text-xs text-red-400 font-bold uppercase mb-1">O Problema</p>
                            <p class="text-sm text-slate-300">Sazonalidade agressiva e metas de produtividade.</p>
                        </div>
                        <div class="bg-green-900/20 p-3 rounded border-l-2 border-green-500">
                            <p class="text-xs text-green-400 font-bold uppercase mb-1">A Solução PRHIMA</p>
                            <p class="text-sm text-slate-300">Equipes flexíveis e treinadas para alta performance.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- NEW SECTION: Governança Contratual -->
    <section class="py-12 bg-prhima-gold">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between text-center md:text-left gap-6">
                <div>
                    <h2 class="text-2xl font-extrabold text-white mb-2">Governança Contratual Flexível</h2>
                    <p class="text-white/90 font-medium">Contratos de 3 a 36 meses com Budget Flat (Sem surpresas).</p>
                </div>
                <div class="flex-shrink-0">
                    <a href="#contato" class="inline-flex items-center px-8 py-3 border-2 border-white text-base font-bold rounded-lg text-white hover:bg-white hover:text-prhima-gold transition-all">
                        Fale com um Consultor
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Prova Social (Números) -->
    <section id="prova-social" class="py-16 bg-prhima-navy border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center divide-y md:divide-y-0 md:divide-x divide-slate-700">
                <div class="p-4">
                    <div class="text-4xl lg:text-5xl font-extrabold text-prhima-lightGold mb-2">+50 Mil</div>
                    <div class="text-slate-300 font-medium uppercase tracking-wide text-sm">Colaboradores Gerenciados</div>
                </div>
                <div class="p-4">
                    <div class="text-4xl lg:text-5xl font-extrabold text-prhima-lightGold mb-2">-34,9%</div>
                    <div class="text-slate-300 font-medium uppercase tracking-wide text-sm">Redução de Passivos Médios</div>
                </div>
                <div class="p-4">
                    <div class="text-4xl lg:text-5xl font-extrabold text-prhima-lightGold mb-2">+90%</div>
                    <div class="text-slate-300 font-medium uppercase tracking-wide text-sm">Satisfação dos Clientes</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer / Contato -->
    <footer id="contato" class="bg-slate-900 pt-20 pb-10 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <!-- Info -->
                <div>
                    <span class="text-3xl font-extrabold tracking-tighter text-white mb-6 block">
                        PRHIMA
                        <span class="text-prhima-gold">.</span>
                    </span>
                    <p class="text-slate-400 text-lg mb-8 leading-relaxed">
                        Eleve o padrão da sua operação. Solicite uma consultoria gratuita e descubra quanto sua empresa pode economizar com segurança jurídica.
                    </p>
                    
                    <div class="space-y-4">
                        <div class="flex items-center text-slate-300">
                            <svg class="w-6 h-6 text-prhima-gold mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span>(21) 96628-6353</span>
                        </div>
                        <div class="flex items-center text-slate-300">
                            <svg class="w-6 h-6 text-prhima-gold mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>comercial@prhima.com.br</span>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <div class="bg-white rounded-2xl p-8 shadow-2xl">
                    <h3 class="text-2xl font-bold text-slate-900 mb-6">Solicitar Proposta Blindada</h3>
                    <form class="space-y-4" onsubmit="event.preventDefault(); alert('Solicitação enviada! (Simulação)');">
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700">Nome Completo</label>
                            <input type="text" id="name" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-prhima-navy focus:ring-prhima-navy sm:text-sm p-3 border" placeholder="Seu nome">
                        </div>
                        <div>
                            <label for="company" class="block text-sm font-medium text-slate-700">Empresa</label>
                            <input type="text" id="company" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-prhima-navy focus:ring-prhima-navy sm:text-sm p-3 border" placeholder="Nome da sua empresa">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-slate-700">Telefone / WhatsApp</label>
                            <input type="tel" id="phone" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-prhima-navy focus:ring-prhima-navy sm:text-sm p-3 border" placeholder="(00) 00000-0000">
                        </div>
                        <button type="submit" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-md shadow-sm text-sm font-bold text-white bg-prhima-navy hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-prhima-navy transition-colors">
                            ENVIAR SOLICITAÇÃO
                        </button>
                        <p class="text-xs text-slate-500 text-center mt-4">
                            Seus dados estão protegidos. Entraremos em contato em até 2 horas úteis.
                        </p>
                    </form>
                </div>
            </div>
            
            <div class="mt-16 pt-8 border-t border-slate-800 text-center">
                <p class="text-slate-500 text-sm">
                    &copy; {{ date('Y') }} PRHIMA Terceirização. Todos os direitos reservados.
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
