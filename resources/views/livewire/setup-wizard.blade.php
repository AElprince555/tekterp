<div class="w-full max-w-2xl">

    {{-- Header Card --}}
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 mb-4 border border-white/20 text-center">
        <div class="inline-flex items-center justify-center w-14 h-14 bg-primary-500 rounded-xl mb-3 shadow-lg shadow-primary-500/30">
            <svg class="w-8 h-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-white">tekt ERP Setup</h1>
        <p class="text-slate-400 text-sm mt-1">Configure your system in a few simple steps</p>

        {{-- Step Progress --}}
        <div class="flex items-center justify-center gap-2 mt-5">
            @foreach([1 => 'Environment', 2 => 'Modules', 3 => 'Submodules', 4 => 'Admin', 5 => 'Finalize'] as $s => $label)
                <div class="flex items-center gap-2">
                    <div class="flex flex-col items-center">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold transition-all duration-300
                            {{ $this->step > $s ? 'bg-green-500 text-white shadow-lg shadow-green-500/30' : ($this->step === $s ? 'bg-primary-500 text-white shadow-lg shadow-primary-500/30' : 'bg-white/10 text-slate-400') }}">
                            @if($this->step > $s)
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd"/>
                                </svg>
                            @else
                                {{ $s }}
                            @endif
                        </div>
                        <span class="text-xs mt-1 {{ $this->step === $s ? 'text-primary-300 font-medium' : 'text-slate-500' }} hidden sm:block">{{ $label }}</span>
                    </div>
                    @if(!$loop->last)
                        <div class="w-8 h-0.5 mb-4 {{ $this->step > $s ? 'bg-green-500' : 'bg-white/10' }} transition-all duration-300"></div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- Main Card --}}
    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">

        {{-- Status Message Banner --}}
        @if($this->statusMessage)
            <div class="bg-red-50 border-b border-red-200 px-6 py-4 flex items-start gap-3">
                <svg class="w-5 h-5 text-red-500 mt-0.5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12ZM12 8.25a.75.75 0 0 1 .75.75v3.75a.75.75 0 0 1-1.5 0V9a.75.75 0 0 1 .75-.75Zm0 8.25a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" clip-rule="evenodd"/>
                </svg>
                <p class="text-red-700 text-sm">{{ $this->statusMessage }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border-b border-red-200 px-6 py-4">
                <ul class="space-y-1">
                    @foreach($errors->all() as $error)
                        <li class="text-red-700 text-sm flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-500 shrink-0"></span>
                            {{ $error }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form wire:submit="nextStep" class="p-8">

            {{-- ==================== STEP 1: Environment ==================== --}}
            @if($this->step === 1)
                <div class="space-y-6">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900">Environment &amp; Database</h2>
                        <p class="text-gray-500 text-sm mt-1">Configure your application and database connection details.</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="appName" class="block text-sm font-medium text-gray-700 mb-1">Application Name</label>
                            <input id="appName" type="text" wire:model="appName"
                                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition @error('appName') border-red-400 bg-red-50 @enderror">
                            @error('appName') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="appUrl" class="block text-sm font-medium text-gray-700 mb-1">Base URL</label>
                            <input id="appUrl" type="text" wire:model="appUrl"
                                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition @error('appUrl') border-red-400 bg-red-50 @enderror">
                            @error('appUrl') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="border-t border-gray-100 pt-5 space-y-4">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Database Connection</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="dbHost" class="block text-sm font-medium text-gray-700 mb-1">DB Host</label>
                                <input id="dbHost" type="text" wire:model="dbHost"
                                    class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition @error('dbHost') border-red-400 bg-red-50 @enderror">
                                @error('dbHost') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="dbName" class="block text-sm font-medium text-gray-700 mb-1">Database Name</label>
                                <input id="dbName" type="text" wire:model="dbName"
                                    class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition @error('dbName') border-red-400 bg-red-50 @enderror">
                                @error('dbName') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="dbUser" class="block text-sm font-medium text-gray-700 mb-1">DB Username</label>
                                <input id="dbUser" type="text" wire:model="dbUser"
                                    class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition @error('dbUser') border-red-400 bg-red-50 @enderror">
                                @error('dbUser') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="dbPassword" class="block text-sm font-medium text-gray-700 mb-1">DB Password</label>
                                <input id="dbPassword" type="password" wire:model="dbPassword"
                                    class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                            </div>
                        </div>
                        @error('dbConnection')
                            <div class="bg-red-50 border border-red-200 rounded-lg p-3 text-red-700 text-sm">
                                <strong>Connection failed:</strong> {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
            @endif

            {{-- ==================== STEP 2: Sectors ==================== --}}
            @if($this->step === 2)
                <div class="space-y-5">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900">Select Business Sectors</h2>
                        <p class="text-gray-500 text-sm mt-1">Choose which sectors your organisation operates in. Core sectors cannot be deactivated.</p>
                    </div>
                    @error('selectedSectors') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-400">{{ count($this->selectedSectors) }} of {{ count(\App\Livewire\SetupWizard::availableSectors()) }} selected</span>
                        <button type="button" wire:click="toggleAllSectors"
                            class="text-xs font-medium text-primary-600 hover:text-primary-800 transition">
                            {{ count($this->selectedSectors) === count(\App\Livewire\SetupWizard::availableSectors()) ? 'Deselect All' : 'Select All' }}
                        </button>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach(\App\Livewire\SetupWizard::availableSectors() as $code => $sector)
                            @php $isSelected = in_array($code, $this->selectedSectors); @endphp
                            @php $isCore = $sector['is_core'] ?? false; @endphp
                            <label class="relative flex items-start gap-3 p-4 border-2 rounded-xl cursor-pointer transition-all duration-150
                                {{ $isSelected ? 'border-primary-500 bg-primary-50 shadow-sm shadow-primary-500/10' : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50' }}
                                {{ $isCore ? 'opacity-80' : '' }}">
                                <input type="checkbox" wire:model.live="selectedSectors" value="{{ $code }}" class="sr-only"
                                    {{ $isCore ? 'disabled checked' : '' }}>
                                <div class="w-5 h-5 mt-0.5 rounded-md border-2 flex items-center justify-center shrink-0 transition-all
                                    {{ $isSelected ? 'bg-primary-500 border-primary-500' : 'border-gray-300' }}">
                                    @if($isSelected)
                                        <svg class="w-3 h-3 text-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <p class="font-semibold text-gray-800 text-sm">{{ $sector['name'] }}</p>
                                        @if($isCore)
                                            <span class="text-xs bg-primary-100 text-primary-700 px-1.5 py-0.5 rounded-full font-medium">Core</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ $code }}</p>
                                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">{{ $sector['description'] }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- ==================== STEP 3: Submodules ==================== --}}
            @if($this->step === 3)
                <div class="space-y-5">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900">Select Submodules</h2>
                        <p class="text-gray-500 text-sm mt-1">Fine-tune your installation by selecting submodules for each active sector.</p>
                    </div>
                    @if(empty($this->selectedSectors))
                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-amber-700 text-sm">
                            No sectors selected. Go back and select at least one sector.
                        </div>
                    @else
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">{{ count($this->selectedSubModules) }} submodule(s) selected</span>
                            <button type="button" wire:click="toggleAllSubModules"
                                class="text-xs font-medium text-primary-600 hover:text-primary-800 transition">
                                {{ count($this->selectedSubModules) === count($this->getAllVisibleSubModuleCodes()) ? 'Deselect All' : 'Select All' }}
                            </button>
                        </div>
                        <div class="space-y-6 max-h-[28rem] overflow-y-auto pr-1">
                            @foreach($this->filteredSubModules as $sectorCode => $subModules)
                                @php $sectorName = \App\Livewire\SetupWizard::availableSectors()[$sectorCode]['name'] ?? $sectorCode; @endphp
                                <div>
                                    <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wider mb-3 flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-primary-500"></span>
                                        {{ $sectorName }}
                                        <span class="text-xs text-gray-400 font-normal normal-case">({{ $sectorCode }})</span>
                                    </h3>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                        @foreach($subModules as $sub)
                                            @php $isSubSelected = in_array($sub['code'], $this->selectedSubModules); @endphp
                                            <label class="relative flex items-center gap-3 p-3 border-2 rounded-xl cursor-pointer transition-all duration-150
                                                {{ $isSubSelected ? 'border-primary-500 bg-primary-50' : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50' }}">
                                                <input type="checkbox" wire:model.live="selectedSubModules" value="{{ $sub['code'] }}" class="sr-only">
                                                <div class="w-4 h-4 rounded border-2 flex items-center justify-center shrink-0 transition-all
                                                    {{ $isSubSelected ? 'bg-primary-500 border-primary-500' : 'border-gray-300' }}">
                                                    @if($isSubSelected)
                                                        <svg class="w-2.5 h-2.5 text-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd"/>
                                                        </svg>
                                                    @endif
                                                </div>
                                                <div>
                                                    <p class="font-medium text-gray-800 text-xs">{{ $sub['name'] }}</p>
                                                    <p class="text-xs text-gray-400">{{ $sub['code'] }}</p>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            {{-- ==================== STEP 4: Admin ==================== --}}
            @if($this->step === 4)
                <div class="space-y-5">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900">Super Admin Account</h2>
                        <p class="text-gray-500 text-sm mt-1">Create the primary administrator account for tekt ERP.</p>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label for="adminName" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <input id="adminName" type="text" wire:model="adminName"
                                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('adminName') border-red-400 bg-red-50 @enderror">
                            @error('adminName') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="adminEmail" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <input id="adminEmail" type="email" wire:model="adminEmail"
                                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('adminEmail') border-red-400 bg-red-50 @enderror">
                            @error('adminEmail') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="adminPassword" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                                <input id="adminPassword" type="password" wire:model="adminPassword"
                                    class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('adminPassword') border-red-400 bg-red-50 @enderror">
                                @error('adminPassword') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="adminPasswordConfirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                                <input id="adminPasswordConfirmation" type="password" wire:model="adminPassword_confirmation"
                                    class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- ==================== STEP 5: Finalize ==================== --}}
            @if($this->step === 5)
                <div class="text-center py-8 space-y-5">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-green-400 to-emerald-500 rounded-full shadow-xl shadow-green-500/30">
                        <svg class="w-10 h-10 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Ready to Launch!</h2>
                        <p class="text-gray-500 mt-2 text-sm">Everything is configured. Click <strong>Finalize</strong> to complete the installation.</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 text-left space-y-2 text-sm text-gray-600">
                        <div class="flex items-center gap-2"><span class="text-green-500">&#10003;</span> Environment &amp; Database configured</div>
                        <div class="flex items-center gap-2"><span class="text-green-500">&#10003;</span> {{ count($this->selectedSectors) }} sector(s) selected</div>
                        <div class="flex items-center gap-2"><span class="text-green-500">&#10003;</span> {{ count($this->selectedSubModules) }} submodule(s) selected</div>
                        <div class="flex items-center gap-2"><span class="text-green-500">&#10003;</span> Admin account ready</div>
                    </div>
                </div>
            @endif

            {{-- Navigation --}}
            <div class="flex justify-between items-center mt-8 pt-6 border-t border-gray-100">
                @if($this->step > 1)
                    <button type="button" wire:click="prevStep"
                        class="inline-flex items-center gap-2 px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M11.78 5.22a.75.75 0 0 1 0 1.06L8.06 10l3.72 3.72a.75.75 0 1 1-1.06 1.06l-4.25-4.25a.75.75 0 0 1 0-1.06l4.25-4.25a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd"/>
                        </svg>
                        Previous
                    </button>
                @else
                    <div></div>
                @endif

                <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg shadow-sm shadow-primary-500/30 transition"
                    wire:loading.attr="disabled" wire:loading.class="opacity-70 cursor-not-allowed">
                    <span wire:loading.remove>
                        {{ $this->step === 5 ? 'Finalize Installation' : 'Continue' }}
                        <svg class="w-4 h-4 inline" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/>
                        </svg>
                    </span>
                    <span wire:loading>
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        Processing&hellip;
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>
