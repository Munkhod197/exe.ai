<div x-show="showSettings" x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-x-12"
     x-transition:enter-end="opacity-100 translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     class="fixed inset-0 z-[100] flex justify-end bg-black/40 backdrop-blur-sm">

    <div class="w-full max-w-[400px] h-full bg-[#09090b] border-l border-white/10 flex flex-col shadow-2xl" @click.away="showSettings = false">
        <div class="p-8 border-b border-white/5 flex items-center justify-between">
            <h2 class="text-xl font-black text-white uppercase tracking-widest">Settings</h2>
            <button @click="showSettings = false" class="text-white/20 hover:text-white text-2xl">&times;</button>
        </div>

        <div class="flex-1 p-8 space-y-10 overflow-y-auto custom-scroll">
            <div class="space-y-4">
                <p class="text-[10px] text-purple-500 font-black uppercase tracking-widest">User Profile</p>
                <div class="flex items-center space-x-4 p-4 bg-white/5 rounded-3xl border border-white/10">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-purple-600 to-pink-600 flex items-center justify-center text-xl font-black neon-glow"
                         x-text="userName.substring(0,2).toUpperCase()"></div>
                    <div class="flex-1">
                        <input type="text" x-model="userName" @input="localStorage.setItem('user_name', userName)"
                               class="bg-transparent border-none text-white font-bold focus:ring-0 text-lg w-full p-0">
                        <p class="text-[9px] text-white/20 uppercase font-black mt-1">Authorized Access</p>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <p class="text-[10px] text-white/20 font-black uppercase tracking-widest">Localization</p>
                <div class="glass-panel rounded-3xl overflow-hidden border border-white/5">
                    <div class="p-4 flex items-center justify-between hover:bg-white/5 cursor-pointer border-b border-white/5">
                        <span class="text-sm font-bold text-white/70">Language</span>
                        <select class="bg-transparent text-purple-400 font-black text-[10px] outline-none border-none cursor-pointer">
                            <option value="mn" class="bg-[#09090b]">MN</option>
                            <option value="en" class="bg-[#09090b]">EN</option>
                        </select>
                    </div>
                    <div class="p-4 flex items-center justify-between hover:bg-white/5 cursor-pointer">
                        <span class="text-sm font-bold text-white/70">Dark Mode</span>
                        <div class="w-10 h-5 bg-purple-600 rounded-full relative shadow-inner cursor-pointer">
                            <div class="absolute right-1 top-1 w-3 h-3 bg-white rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-10 space-y-4">
                <button @click="clearHistory()"
                        class="w-full py-4 bg-red-500/10 border border-red-500/20 rounded-2xl text-red-500 text-[10px] font-black uppercase tracking-widest hover:bg-red-500/20 transition-all active:scale-95">
                    Clear All Data
                </button>

                <button @click="logout()"
                        class="w-full py-4 bg-white/5 border border-white/5 rounded-2xl text-white/40 text-[10px] font-black uppercase tracking-widest hover:bg-white/10 hover:text-white transition-all active:scale-95">
                    Sign Out System
                </button>
            </div>
        </div>
    </div>
</div>
<script>
    function chatSystem() {
    return {
        // ... бусад хувьсагчууд
        showSettings: false,
        isLoggedIn: localStorage.getItem('isLoggedIn') === 'true',
        userName: localStorage.getItem('user_name') || 'Administrator',

        // Системээс гарах
        logout() {
            if (confirm("Системээс гарах уу?")) {
                this.isLoggedIn = false;
                localStorage.removeItem('isLoggedIn');
                this.showSettings = false;
                // Хэрэв Laravel auth ашиглаж байгаа бол энд redirect эсвэл API дуудаж болно
                window.location.reload();
            }
        },

        // Бүх өгөгдлийг цэвэрлэх (Local Storage)
        clearHistory() {
            if (confirm("Бүх чатын түүх болон тохиргоог устгах уу? Энэ үйлдлийг буцаах боломжгүй.")) {
                localStorage.clear();
                this.messages = [];
                this.chatHistory = [];
                window.location.reload();
            }
        }
    }
}
</script>
