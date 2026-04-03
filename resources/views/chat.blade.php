<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EXE.AI v1 | Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">

    <style>
        /* Үндсэн Dark Mode (Default) */
        :root {
            --bg-color: #030306;
            --panel-bg: rgba(255, 255, 255, 0.03);
            --text-color: #ffffff;
            --sidebar-bg: rgba(13, 11, 20, 0.8);
        }

        /* Light Mode Styles */
        .light-mode {
            --bg-color: #f4f4f9;
            --panel-bg: rgba(0, 0, 0, 0.05);
            --text-color: #1a1a1a;
            --sidebar-bg: rgba(255, 255, 255, 0.9);
        }

        body {
            background-color: var(--bg-color) !important;
            color: var(--text-color);
            font-family: 'Plus Jakarta Sans', sans-serif;
            height: 100vh;
            overflow: hidden;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .glass-panel { background: var(--panel-bg) !important; backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.08); }
        .sidebar-dark { background-color: var(--sidebar-bg) !important; border-right: 1px solid rgba(255, 255, 255, 0.05); }
        .neon-glow { box-shadow: 0 0 20px rgba(168, 85, 247, 0.4); }
        .cyber-gradient { background: radial-gradient(circle at top right, rgba(139, 92, 246, 0.1), transparent), radial-gradient(circle at bottom left, rgba(236, 72, 153, 0.05), transparent); }

        /* Toggle Switch Animation */
        .toggle-dot { transition: transform 0.2s ease-in-out; }
        .translate-x-full { transform: translateX(1.25rem); }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body :class="{ 'light-mode': !darkMode }" class="flex cyber-gradient" x-data="chatSystem()" x-init="init()">

    <div x-show="showSettings" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-x-12"
         x-transition:enter-end="opacity-100 translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         class="fixed inset-0 z-[100] flex justify-end bg-black/40 backdrop-blur-sm">

        <div class="w-full max-w-[400px] h-full bg-[#09090b] border-l border-white/10 flex flex-col shadow-2xl"
             :class="{ 'bg-white border-l-black/10': !darkMode }" @click.away="showSettings = false">

            <div class="p-8 border-b border-white/5 flex items-center justify-between">
                <h2 class="text-xl font-black uppercase tracking-widest" :class="darkMode ? 'text-white' : 'text-black'" x-text="t('settings')"></h2>
                <button @click="showSettings = false" class="text-white/20 hover:text-white text-2xl" :class="!darkMode && 'text-black/40'">&times;</button>
            </div>

            <div class="flex-1 p-8 space-y-10 overflow-y-auto custom-scroll">
                <div class="space-y-4">
                    <p class="text-[10px] text-purple-500 font-black uppercase tracking-widest" x-text="t('profile')"></p>
                    <div class="flex items-center space-x-4 p-4 bg-white/5 rounded-3xl border border-white/10">
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-purple-600 to-pink-600 flex items-center justify-center text-xl font-black text-white neon-glow"
                             x-text="userName.substring(0,2).toUpperCase()"></div>
                        <div class="flex-1">
                            <input type="text" x-model="userName" @input="saveUserName()" class="bg-transparent border-none font-bold focus:ring-0 text-lg w-full p-0" :class="darkMode ? 'text-white' : 'text-black'">
                            <p class="text-[9px] text-white/20 uppercase font-black mt-1" x-text="t('auth_access')"></p>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <p class="text-[10px] text-white/20 font-black uppercase tracking-widest" x-text="t('localization')"></p>
                    <div class="glass-panel rounded-3xl overflow-hidden border border-white/5">
                        <div class="p-4 flex items-center justify-between hover:bg-white/5 cursor-pointer border-b border-white/5">
                            <span class="text-sm font-bold" :class="darkMode ? 'text-white/70' : 'text-black/70'" x-text="t('language')"></span>
                            <select x-model="locale" @change="changeLanguage($event.target.value)"
                                    class="bg-transparent text-purple-400 font-black text-[10px] outline-none border-none cursor-pointer">
                                <option value="mn" class="bg-[#09090b] text-white">MN</option>
                                <option value="en" class="bg-[#09090b] text-white">EN</option>
                            </select>
                        </div>
                        <div class="p-4 flex items-center justify-between hover:bg-white/5 cursor-pointer" @click="toggleDarkMode()">
                            <span class="text-sm font-bold" :class="darkMode ? 'text-white/70' : 'text-black/70'" x-text="t('dark_mode')"></span>
                            <div class="w-11 h-6 rounded-full relative transition-colors duration-200"
                                 :class="darkMode ? 'bg-purple-600' : 'bg-gray-300'">
                                <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full toggle-dot shadow-sm"
                                     :class="{ 'translate-x-5': darkMode }"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-10 space-y-4">
                    <button @click="clearHistory()" class="w-full py-4 bg-red-500/10 border border-red-500/20 rounded-2xl text-red-500 text-[10px] font-black uppercase tracking-widest hover:bg-red-500/20 transition-all active:scale-95" x-text="t('clear_data')"></button>
                    <button @click="logout()" class="w-full py-4 bg-white/5 border border-white/5 rounded-2xl text-white/40 text-[10px] font-black uppercase tracking-widest hover:bg-white/10 hover:text-white transition-all active:scale-95" x-text="t('sign_out')"></button>
                </div>
            </div>
        </div>
    </div>

    <aside class="w-20 sidebar-dark flex flex-col items-center py-8 justify-between z-20">
        <div class="space-y-10 flex flex-col items-center">
            <div class="w-11 h-11 bg-purple-600 rounded-xl flex items-center justify-center neon-glow cursor-pointer hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <nav class="flex flex-col space-y-8 text-white/20">
                <div class="text-pink-500 cursor-pointer"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"></path></svg></div>
                <div class="hover:text-purple-500 transition-colors cursor-pointer" @click="showSettings = true">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
                </div>
            </nav>
        </div>
        <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-purple-500 to-pink-500 flex items-center justify-center text-[10px] font-black border-2 border-white/10 cursor-pointer shadow-lg text-white"
             x-text="userName.substring(0,2).toUpperCase()" @click="showSettings = true"></div>
    </aside>

    <main class="flex-1 flex flex-col relative">
        <header class="h-16 border-b border-white/5 flex items-center px-8 justify-between">
            <div class="flex items-center space-x-2">
                <span class="font-black tracking-tighter text-lg" :class="darkMode ? 'text-white/90' : 'text-black'">EXE.AI</span>
                <span class="text-[10px] text-purple-500 font-bold px-2 py-0.5 glass-panel rounded">v1.0</span>
            </div>
            <div class="flex items-center space-x-2">
                <span class="text-[10px] font-bold uppercase tracking-widest" :class="darkMode ? 'text-white/40' : 'text-black/40'" x-text="isLoggedIn ? t('system_online') : t('access_restricted')"></span>
                <span :class="isLoggedIn ? 'bg-emerald-500 shadow-[0_0_10px_#10b981]' : 'bg-red-500 shadow-[0_0_10px_#ef4444]'" class="w-2 h-2 rounded-full animate-pulse"></span>
            </div>
        </header>

        <div class="flex flex-1 overflow-hidden">
            <div class="w-72 border-r border-white/5 flex flex-col p-6 space-y-6 bg-black/5">
                <button @click="createNewChat()" class="w-full py-3 glass-panel rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-purple-600 hover:text-white transition-all border-white/10 shadow-lg" x-text="t('new_chat')"></button>
                <div class="flex-1 overflow-y-auto custom-scroll">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] mb-4 opacity-30" x-text="t('history')"></p>
                    <div class="space-y-2">
                        <template x-for="chat in chatHistory" :key="chat.id">
                            <div class="p-3 glass-panel rounded-xl text-xs border-white/5 hover:border-purple-500/40 cursor-pointer truncate transition-all opacity-70 hover:opacity-100" x-text="chat.title"></div>
                        </template>
                    </div>
                </div>
            </div>

            <div class="flex-1 flex flex-col relative">
                <div class="flex-1 overflow-y-auto p-10 space-y-8 custom-scroll" id="chat-content">
                    <template x-for="msg in messages" :key="msg.id">
                        <div :class="msg.isUser ? 'flex justify-end' : 'flex space-x-4'">
                            <template x-if="!msg.isUser">
                                <div class="w-10 h-10 rounded-xl bg-purple-600/10 border border-purple-500/20 flex items-center justify-center flex-shrink-0 neon-glow h-fit">
                                    <svg class="w-5 h-5 text-purple-400" fill="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </div>
                            </template>
                            <div :class="msg.isUser ? 'bg-purple-600/20 border border-purple-500/30 p-5 rounded-2xl rounded-tr-none max-w-xl' : 'glass-panel p-5 rounded-2xl rounded-tl-none max-w-xl border-white/5'">
                                <p class="text-sm leading-relaxed whitespace-pre-wrap" x-text="msg.text"></p>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="p-10">
                    <div class="max-w-4xl mx-auto">
                        <form @submit.prevent="send" class="glass-panel p-2 rounded-[2rem] flex items-center border-white/10 shadow-2xl relative group">
                            <input x-model="userInput" type="text" :placeholder="t('input_placeholder')" class="flex-1 bg-transparent border-none text-sm px-4 placeholder-black/20 focus:ring-0" :class="!darkMode && 'text-black'">
                            <button type="submit" class="bg-gradient-to-r from-purple-600 to-pink-600 px-8 py-3 rounded-[1.5rem] text-[10px] font-black uppercase tracking-widest text-white hover:scale-105 active:scale-95 neon-glow">Send</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function chatSystem() {
            return {
                isLoggedIn: true,
                showSettings: false,
                darkMode: localStorage.getItem('darkMode') === 'true' || localStorage.getItem('darkMode') === null,
                userInput: '',
                userName: localStorage.getItem('user_name') || 'Administrator',
                locale: localStorage.getItem('locale') || 'mn',
                messages: JSON.parse(localStorage.getItem('exe_messages') || '[]'),
                chatHistory: JSON.parse(localStorage.getItem('exe_history') || '[]'),

                translations: {
                    mn: {
                        settings: "Тохиргоо", profile: "Хэрэглэгч", auth_access: "Эрх бүхий хандалт",
                        localization: "Хэл ба Харагдац", language: "Хэл сонгох", dark_mode: "Харанхуй горим",
                        clear_data: "Өгөгдөл устгах", sign_out: "Гарах", new_chat: "+ Шинэ чат",
                        history: "Түүх", input_placeholder: "Ямар нэг зүйл бичнэ үү...",
                        system_online: "Систем онлайн", logout_confirm: "Гарах уу?", ai_thinking: "EXE.AI бодож байна..."
                    },
                    en: {
                        settings: "Settings", profile: "Profile", auth_access: "Authorized Access",
                        localization: "Localization", language: "Language", dark_mode: "Dark Mode",
                        clear_data: "Clear History", sign_out: "Logout", new_chat: "+ New Chat",
                        history: "History", input_placeholder: "Type something...",
                        system_online: "System Online", logout_confirm: "Logout?", ai_thinking: "EXE.AI is thinking..."
                    }
                },

                t(key) { return this.translations[this.locale][key] || key; },

                init() {
                    if (localStorage.getItem('darkMode') === null) {
                        localStorage.setItem('darkMode', 'true');
                    }
                    this.scrollChat();
                },

                toggleDarkMode() {
                    this.darkMode = !this.darkMode;
                    localStorage.setItem('darkMode', this.darkMode);
                },

                changeLanguage(lang) {
                    this.locale = lang;
                    localStorage.setItem('locale', lang);
                },

                saveUserName() {
                    localStorage.setItem('user_name', this.userName);
                },

                send() {
                    if (!this.userInput.trim()) return;
                    this.messages.push({ id: Date.now(), text: this.userInput, isUser: true });

                    if (this.messages.length === 1) {
                        this.chatHistory.unshift({ id: Date.now(), title: this.userInput.substring(0, 20) });
                        localStorage.setItem('exe_history', JSON.stringify(this.chatHistory));
                    }

                    const tempInput = this.userInput;
                    this.userInput = '';
                    this.saveAndScroll();

                    setTimeout(() => {
                        this.messages.push({ id: Date.now()+1, text: "Хариулт боловсруулж байна...", isUser: false });
                        this.saveAndScroll();
                    }, 8000);
                },

                saveAndScroll() {
                    localStorage.setItem('exe_messages', JSON.stringify(this.messages));
                    this.scrollChat();
                },

                scrollChat() {
                    this.$nextTick(() => {
                        const el = document.getElementById('chat-content');
                        if (el) el.scrollTo({ top: el.scrollHeight, behavior: 'smooth' });
                    });
                },

                createNewChat() {
                    this.messages = [];
                    localStorage.removeItem('exe_messages');
                },

                logout() { if (confirm(this.t('logout_confirm'))) { localStorage.clear(); location.reload(); } },
                clearHistory() { if (confirm("Clear?")) { localStorage.clear(); location.reload(); } }
            }
        }
    </script>
</body>
</html>
