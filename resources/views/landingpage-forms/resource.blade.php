{{--
// Last Modified: 2026-12-03
// Developed By: Streams Tech Ltd.
// Description: Renders landing page Resource tab (user manuals, SOP, tutorials, mobile app) with language support.
--}}
@php
    // Files are served from public/manuals. Drop the SOP PDF and APK there with these names.
    $manualWeb = asset('manuals/IMIS_User_Manual_Bangla_Web_Final.pdf');
    $manualMobile = asset('manuals/IMIS_User_Manual_Mobile_Final.pdf');
    $manualCitizen = asset('manuals/IMIS_Citizen_Manual_Final.pdf');
    $sopFile = asset('manuals/IMIS_LXP_SOP_Final.pdf');
    $apkFile = asset('manuals/IMIS_Mobile_App.apk');

    $downloadIcon = '<svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v11m0 0l-4.5-4.5M12 15l4.5-4.5M4 17v2a1 1 0 001 1h14a1 1 0 001-1v-2"/></svg>';
    $pdfIconSmall = '<svg class="w-6 h-7 shrink-0" viewBox="0 0 24 28" aria-hidden="true"><path d="M3 1h12l6 6v19a1 1 0 01-1 1H3a1 1 0 01-1-1V2a1 1 0 011-1z" fill="#fff" stroke="#1e293b" stroke-width="1.5"/><path d="M15 1v6h6" fill="none" stroke="#1e293b" stroke-width="1.5"/><rect x="0.5" y="15" width="17" height="9" rx="1.5" fill="#e11d2e"/><text x="9" y="22" text-anchor="middle" font-family="Arial, sans-serif" font-size="6.5" font-weight="700" fill="#fff">PDF</text></svg>';
@endphp

<!-- RESOURCE TAB -->
<div id="resource" class="tab-content py-8 md:py-12 min-h-[calc(100vh-100px)] animate-fadeIn">
    <div class="max-w-6xl mx-auto">
        <!-- PAGE HEADER -->
        <div class="border-l-[5px] border-primary pl-6 mb-10">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight">{{ __('resource.page_title') }}</h1>
            <p class="mt-3 text-base md:text-lg text-slate-600">{{ __('resource.page_subtitle') }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <!-- USER MANUAL -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-md p-6 md:p-7 flex gap-6">
                <div class="hidden sm:flex items-start gap-6 shrink-0">
                    <div class="w-20 h-20 md:w-[88px] md:h-[88px] rounded-2xl bg-blue-50 flex items-center justify-center">
                        <svg class="w-12 h-12 text-primary" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.5C10.5 5.2 8.2 4.5 5.5 4.5c-.9 0-1.8.1-2.5.3v14c.7-.2 1.6-.3 2.5-.3 2.7 0 5 .7 6.5 2m0-14c1.5-1.3 3.8-2 6.5-2 .9 0 1.8.1 2.5.3v14c-.7-.2-1.6-.3-2.5-.3-2.7 0-5 .7-6.5 2m0-14v14"/>
                        </svg>
                    </div>
                    <div class="w-px self-stretch bg-slate-200"></div>
                </div>
                <div class="flex-1 min-w-0">
                    <h2 class="text-2xl font-bold text-slate-900 mb-3">{{ __('resource.user_manual_title') }}</h2>
                    <div class="space-y-2">
                        @foreach ([
                            ['label' => __('resource.manual_web'), 'url' => $manualWeb],
                            ['label' => __('resource.manual_mobile'), 'url' => $manualMobile],
                            ['label' => __('resource.manual_citizen'), 'url' => $manualCitizen],
                        ] as $manual)
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-x-3 gap-y-1.5 border border-slate-200 bg-slate-50/60 rounded-lg pl-3 pr-1.5 py-1.5">
                                <div class="flex items-center gap-3">
                                    {!! $pdfIconSmall !!}
                                    <span class="text-lg font-medium text-slate-800 whitespace-nowrap">{{ $manual['label'] }}</span>
                                </div>
                                <a href="{{ $manual['url'] }}" target="_blank" rel="noopener"
                                    class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-blue-900 text-white text-sm font-medium rounded-md px-4 py-1.5 transition-colors whitespace-nowrap">
                                    {!! $downloadIcon !!}
                                    {{ __('resource.download_pdf') }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- SOP -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-md p-6 md:p-7 flex gap-6">
                <div class="hidden sm:flex items-start gap-6 shrink-0">
                    <div class="w-20 h-20 md:w-[88px] md:h-[88px] rounded-2xl bg-blue-50 flex items-center justify-center">
                        <svg class="w-11 h-12" viewBox="0 0 24 28" aria-hidden="true">
                            <path d="M3 1h12l6 6v19a1 1 0 01-1 1H3a1 1 0 01-1-1V2a1 1 0 011-1z" fill="#fff" stroke="#1e293b" stroke-width="1.3"/>
                            <path d="M15 1v6h6" fill="none" stroke="#1e293b" stroke-width="1.3"/>
                            <rect x="1" y="14" width="20" height="10" rx="1.5" fill="#e11d2e"/>
                            <text x="11" y="21.6" text-anchor="middle" font-family="Arial, sans-serif" font-size="7" font-weight="700" fill="#fff">PDF</text>
                        </svg>
                    </div>
                    <div class="w-px self-stretch bg-slate-200"></div>
                </div>
                <div class="flex-1 min-w-0">
                    <h2 class="text-2xl font-bold text-slate-900 mt-2">{{ __('resource.sop_title') }}</h2>
                    <p class="text-slate-600 mt-2 mb-6">{{ __('resource.sop_description') }}</p>
                    <a href="{{ $sopFile }}" target="_blank" rel="noopener"
                        class="inline-flex items-center gap-3 bg-primary hover:bg-blue-900 text-white text-base font-medium rounded-md px-6 py-2.5 transition-colors">
                        {!! $downloadIcon !!}
                        {{ __('resource.download_pdf') }}
                    </a>
                </div>
            </div>

            <!-- AUDIO VISUAL TUTORIAL -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-md p-6 md:p-7 flex gap-6">
                <div class="hidden sm:flex items-start gap-6 shrink-0">
                    <div class="w-20 h-20 md:w-[88px] md:h-[88px] rounded-2xl bg-blue-50 flex items-center justify-center">
                        <svg class="w-12 h-12 text-primary" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="9.5"/>
                            <path d="M10 8.2v7.6L16 12l-6-3.8z" fill="currentColor" stroke="none"/>
                        </svg>
                    </div>
                    <div class="w-px self-stretch bg-slate-200"></div>
                </div>
                <div class="flex-1 min-w-0">
                    <h2 class="text-2xl font-bold text-slate-900 mt-2">{{ __('resource.av_title') }}</h2>
                    <p class="text-slate-600 mt-2 mb-6">{{ __('resource.av_description') }}</p>
                    <span aria-disabled="true"
                        class="inline-flex items-center justify-center bg-slate-200 text-slate-600 text-base font-medium rounded-md px-12 py-2.5 cursor-not-allowed select-none">
                        {{ __('resource.coming_soon') }}
                    </span>
                </div>
            </div>

            <!-- MOBILE APP -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-md p-6 md:p-7 flex gap-6">
                <div class="hidden sm:flex items-start gap-6 shrink-0">
                    <div class="w-20 h-20 md:w-[88px] md:h-[88px] rounded-2xl bg-blue-50 flex items-center justify-center">
                        <svg class="w-12 h-12 text-primary" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="6.5" y="2.5" width="11" height="19" rx="2"/>
                            <path stroke-linecap="round" d="M11 18.5h2"/>
                        </svg>
                    </div>
                    <div class="w-px self-stretch bg-slate-200"></div>
                </div>
                <div class="flex-1 min-w-0">
                    <h2 class="text-2xl font-bold text-slate-900 mt-2">{{ __('resource.app_title') }}</h2>
                    <p class="text-slate-600 mt-2 mb-6">{{ __('resource.app_description') }}</p>
                    <a href="{{ $apkFile }}" download
                        class="inline-flex items-center gap-3 bg-primary hover:bg-blue-900 text-white text-base font-medium rounded-md px-6 py-2.5 transition-colors">
                        {!! $downloadIcon !!}
                        {{ __('resource.download_apk') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
