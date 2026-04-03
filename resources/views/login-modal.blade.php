<div x-show="showLogin" x-cloak
     x-transition:enter="transition ease-out duration-500"
     x-transition:enter-start="opacity-0 scale-110 blur-2xl"
     x-transition:enter-end="opacity-100 scale-100 blur-0"
     class="fixed inset-0 z-[110] flex items-center justify-center p-6 bg-black/80 backdrop-blur-2xl">

    <div class="w-full max-w-sm bg-[#0d0b14] p-10 rounded-[3rem] border border-white/10 text-center space-y-8 shadow-2xl">
        <div class="w-20 h-20 bg-purple-600 rounded-[2rem] mx-auto flex items-center justify-center neon-glow rotate-12">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
        </div>
        <div>
            <h2 class="text-2xl font-black text-white tracking-tighter uppercase italic">Authorize</h2>
            <p class="text-[10px] text-white/20 font-bold uppercase tracking-widest mt-2">Enter your credentials to sync with EXE.AI</p>
        </div>
        <div class="space-y-3 text-left">
            <label class="text-[9px] text-white/30 font-black uppercase ml-2">Access Key</label>
            <input type="text" placeholder="ADMIN_USR" class="w-full bg-white/5 border border-white/10 rounded-2xl p-4 text-sm text-white outline-none focus:border-purple-500 transition-all">
        </div>
        <button @click="login()" class="w-full py-4 bg-white text-black rounded-2xl text-[10px] font-black uppercase tracking-[0.3em] hover:bg-purple-600 hover:text-white transition-all">
            Access System
        </button>
    </div>
</div>
