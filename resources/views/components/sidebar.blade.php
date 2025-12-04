<div id="sidebar-container"
     class="fixed inset-y-0 left-0 z-50 w-64 bg-white text-gray-600 transform -translate-x-full transition-transform duration-300 ease-[cubic-bezier(0.4,0,0.2,1)] md:translate-x-0 md:left-3 md:top-3 md:bottom-3 md:h-[calc(100vh-24px)] md:rounded-2xl cardElevated flex flex-col font-sans">

    <div class="flex items-center justify-center h-24 border-b border-gray-100/50">
        <div class="flex items-center gap-3 gap-x-0">

            <img src="{{ asset('images/KayanaHealthCenter.png') }}" class="w-20 h-20 -m-3 rounded-xl" alt="">
            <div class="flex flex-col">
                <span class="text-lg font-bold tracking-tight text-gray-800 leading-none">Kayana</span>
                <span class="text-xs font-semibold text-green-600 tracking-widest uppercase">Health Center</span>
            </div>
        </div>
    </div>

    <nav class="flex-grow p-4 space-y-1 overflow-y-auto custom-scrollbar">
        <p class="px-4 pb-2 text-[10px] font-bold text-gray-400 uppercase tracking-wider">Menu Utama</p>

        @foreach ($menuItems as $item)
            @if (!$item['is_group'])
                <a href="{{ $item['route'] }}"
                   class="sidebar-link group relative flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 ease-out mb-1
                          @if ($isActive($item['route']) == 'true')
                              bg-emerald-50 text-emerald-700 border border-emerald-100
                          @else
                              text-gray-500 hover:bg-gray-50 hover:text-emerald-600
                          @endif">
                    <span class="w-5 h-5 mr-3 transition-colors duration-200 @if($isActive($item['route']) == 'true') text-emerald-600 @else text-gray-400 group-hover:text-emerald-600 @endif">
                        @if($item['icon'] == 'grid') <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        @elseif($item['icon'] == 'pill') <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                        @elseif($item['icon'] == 'dollar') <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        @else <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> @endif
                    </span>
                    <span class="font-medium tracking-wide">{{ $item['name'] }}</span>
                </a>
            @else
                <div class="sidebar-dropdown-group mb-1">
                    <button type="button"
                            class="dropdown-toggle w-full group flex items-center justify-between px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 ease-out text-gray-500 hover:bg-gray-50 hover:text-emerald-600"
                            aria-controls="dropdown-{{ Str::slug($item['name']) }}"
                            aria-expanded="false">
                        <div class="flex items-center">
                            <span class="w-5 h-5 mr-3 text-gray-400 group-hover:text-emerald-600 transition-colors">
                                @if($item['icon'] == 'activity') <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                @else <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg> @endif
                            </span>
                            <span class="tracking-wide">{{ $item['name'] }}</span>
                        </div>
                        <svg class="w-4 h-4 text-gray-400 transition-transform duration-300 ease-out group-hover:text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    <div id="dropdown-{{ Str::slug($item['name']) }}"
                         class="grid grid-rows-[0fr] opacity-0 transition-all duration-300 ease-in-out">
                        <div class="overflow-hidden">
                            <ul class="py-1 ml-6 pl-3 border-l-2 border-gray-100 space-y-1">
                                @foreach ($item['sub_items'] as $subItem)
                                    <li>
                                        <a href="{{ $subItem['route'] }}"
                                           class="block px-3 py-2 text-[13px] rounded-lg transition-all duration-200
                                                  @if ($isActive($subItem['route']) == 'true')
                                                      text-emerald-700 font-semibold bg-emerald-50 translate-x-1
                                                  @else
                                                      text-gray-500 hover:text-emerald-600 hover:translate-x-1
                                                  @endif">
                                            {{ $subItem['name'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </nav>

    <div class="p-4 border-t border-gray-100/50">
        <a href="{{ route('profile') }}" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-gray-50 transition-colors duration-200 group border border-transparent hover:border-gray-100">
            <div class="relative">
                <img class="w-9 h-9 rounded-full object-cover ring-2 ring-gray-100 group-hover:ring-emerald-100" src="https://ui-avatars.com/api/?name=Dr+Aditya&background=10b981&color=fff" alt="User">
                <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-500 border-2 border-white rounded-full"></span>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-gray-700 group-hover:text-emerald-700 truncate transition-colors">Dr. Aditya P.</p>
                <p class="text-[11px] text-gray-400 truncate group-hover:text-gray-500">Kepala Poli Umum</p>
            </div>
        </a>
    </div>

    <button id="sidebar-close-btn" class="absolute top-4 right-4 p-1 text-gray-400 hover:text-red-500 md:hidden">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>
</div>
