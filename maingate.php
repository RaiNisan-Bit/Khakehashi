<?php
/**
 * Template Name: Main Gate Portal
 *
 * @package khakehashi
 */

// यो फङ्सनले माथिको header-maingate.php फाइललाई तान्न सक्छ
get_header( 'maingate' ); 
?>

<section class="relative bg-slate-50 overflow-hidden py-24 sm:py-32">
    <div class="absolute top-[-25%] left-[-15%] w-[550px] h-[550px] bg-gradient-to-br from-teal-500/10 to-transparent rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-[-20%] right-[-10%] w-[650px] h-[650px] bg-gradient-to-tl from-orange-500/5 to-transparent rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="inline-flex items-center gap-1.5 py-1.5 px-4 rounded-full text-xs font-bold bg-slate-900 text-white uppercase tracking-widest mb-6 shadow-sm">
            Corporate Profile
        </span>
        <h1 class="text-4xl sm:text-6xl font-extrabold text-slate-900 tracking-tight leading-tight max-w-4xl mx-auto">
            Building Global Bridges to Your <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-600 to-orange-500">Aspirations</span>
        </h1>
        <p class="text-xs font-bold tracking-widest text-slate-400 mt-4 uppercase">
            Khakehashi Group &bull; 架け橋
        </p>
        <p class="mt-6 text-base sm:text-lg text-slate-500 max-w-3xl mx-auto leading-relaxed">
            Khakehashi Group stands as a premier multidimensional corporate gateway in Nepal. We systematically unify expert operations to bridge human potential with world-class opportunities—delivering strategic pathways in global education frameworks and crafting seamless elite aviation networks.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
    <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
        <span class="text-xs font-bold text-teal-600 uppercase tracking-widest bg-teal-50 px-3 py-1 rounded-full">Operational Divisions</span>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight sm:text-4xl">Select Your Specialized Portal</h2>
        <p class="text-base text-slate-500">Navigate directly to our dedicated management platforms using the system linkages below.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-stretch">
        
        <div class="flex flex-col justify-between bg-white rounded-3xl border border-slate-100 shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group">
            <div class="p-8 sm:p-12 space-y-6">
                <div class="flex items-center justify-between">
                    <div class="w-20 h-20 p-2 bg-slate-50 rounded-2xl flex items-center justify-center border border-slate-100 shadow-inner group-hover:scale-105 transition-transform">
                       <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/no-bg-logo.png'); ?>" alt="logo">
                    </div>
                    <span class="text-xs font-extrabold tracking-wider text-orange-600 bg-orange-50 px-3 py-1 rounded-md uppercase">Language & Documentation</span>
                </div>
                
                <div class="space-y-2">
                    <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Khakehashi Education</h3>
                    <p class="text-sm font-semibold text-teal-600">Premium Visa Consultation Framework</p>
                </div>
                <p class="text-slate-500 leading-relaxed text-sm sm:text-base">
                    An elite scholastic institute specializing in immersive Japanese language training, test compliance preparation (NAT/JLPT), and robust structural student visa processing.
                </p>
            </div>
            <div class="p-8 sm:p-12 bg-slate-50/80 border-t border-slate-100">
                <a href="<?php echo get_permalink(18); ?>" class="w-full inline-flex items-center justify-center text-center py-4 px-6 font-bold text-white rounded-xl bg-gradient-to-r from-teal-600 to-orange-500 hover:from-teal-700 hover:to-orange-600 shadow-md transition-all group-hover:translate-y-[-2px]">
                    Access Education Portal
                    <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>

        <div class="flex flex-col justify-between bg-white rounded-3xl border border-slate-100 shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group">
            <div class="p-8 sm:p-12 space-y-6">
                <div class="flex items-center justify-between">
                    <div class="w-20 h-20 p-2 bg-slate-50 rounded-2xl flex items-center justify-center border border-slate-100 shadow-inner group-hover:scale-105 transition-transform">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/logo-travels.jpg" alt="Travels Logo" class="max-w-full max-h-full object-contain">
                    </div>
                    <span class="text-xs font-extrabold tracking-wider text-blue-600 bg-blue-50 px-3 py-1 rounded-md uppercase">Aviation & Logistics</span>
                </div>
                
                <div class="space-y-2">
                    <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Khakehashi Travels</h3>
                    <p class="text-sm font-semibold text-blue-900">Global Flight Routing & Luxury Itineraries</p>
                </div>
                <p class="text-slate-500 leading-relaxed text-sm sm:text-base">
                    A modern corporate travel structure executing seamless international ticketing operations, destination logistics, custom holiday packages, and full flight compliance.
                </p>
            </div>
            <div class="p-8 sm:p-12 bg-slate-50/80 border-t border-slate-100">
                <a href="<?php echo esc_url( home_url( '/travel/' ) ); ?>" class="w-full inline-flex items-center justify-center text-center py-4 px-6 font-bold text-white rounded-xl bg-[#0b2545] hover:bg-[#134074] shadow-md transition-all group-hover:translate-y-[-2px]">
                    Access Travels Portal
                    <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>

    </div>
</section>

</body>
</html>