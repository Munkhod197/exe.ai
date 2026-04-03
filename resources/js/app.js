import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.data('chatSystem', () => ({
        // --- Төлөвүүд (State) ---
        isLoggedIn: localStorage.getItem('isLoggedIn') === 'true',
        showLogin: false,
        showSettings: false,
        userInput: '',
        userName: localStorage.getItem('user_name') || 'Administrator',
        selectedFile: '',
        messages: JSON.parse(localStorage.getItem('exe_messages') || '[]'),
        chatHistory: JSON.parse(localStorage.getItem('exe_history') || '[]'),

        // --- Хэлний тохиргоо (i18n) ---
        locale: localStorage.getItem('locale') || 'mn',
        translations: {
            mn: {
                dashboard: "Хянах самбар",
                new_chat: "+ Шинэ чат",
                history: "Чатны түүх",
                no_history: "Түүх байхгүй байна",
                input_placeholder: "EXE.AI-тай ярилцах...",
                settings: "Тохиргоо",
                profile: "Хэрэглэгчийн мэдээлэл",
                sign_out: "Системээс гарах",
                clear_data: "Өгөгдлийг цэвэрлэх",
                language: "Хэл сонгох",
                auth_access: "Зөвшөөрөгдсөн хандалт"
            },
            en: {
                dashboard: "Dashboard",
                new_chat: "+ New Chat",
                history: "Chat History",
                no_history: "No history available",
                input_placeholder: "Talk to EXE.AI...",
                settings: "Settings",
                profile: "User Profile",
                sign_out: "Sign Out",
                clear_data: "Clear All Data",
                language: "Language",
                auth_access: "Authorized Access"
            }
        },

        // --- Эхлүүлэх функц ---
        init() {
            this.$watch('userName', value => localStorage.setItem('user_name', value));
            this.scrollChat();
        },

        // --- Туслах функцүүд ---
        t(key) {
            return this.translations[this.locale][key] || key;
        },

        changeLanguage(lang) {
            this.locale = lang;
            localStorage.setItem('locale', lang);
        },

        // --- Системийн функцүүд ---
        login() {
            this.isLoggedIn = true;
            localStorage.setItem('isLoggedIn', 'true');
            this.showLogin = false;
        },

        logout() {
            if (confirm(this.locale === 'mn' ? "Системээс гарах уу?" : "Sign out from system?")) {
                this.isLoggedIn = false;
                localStorage.removeItem('isLoggedIn');
                this.showSettings = false;
                window.location.reload();
            }
        },

        clearHistory() {
            if (confirm(this.locale === 'mn' ? "Бүх өгөгдлийг устгах уу?" : "Clear all data?")) {
                localStorage.clear();
                window.location.reload();
            }
        },

        send() {
            if (!this.userInput.trim() && !this.selectedFile) return;

            const newMsg = {
                id: Date.now(),
                text: this.userInput,
                isUser: true,
                file: this.selectedFile
            };

            this.messages.push(newMsg);

            // Түүхэнд нэмэх (Анхны мессеж бол)
            if (this.messages.length === 1) {
                this.chatHistory.unshift({
                    id: Date.now(),
                    title: this.userInput.substring(0, 20) + "..."
                });
                localStorage.setItem('exe_history', JSON.stringify(this.chatHistory));
            }

            this.saveAndScroll();
            this.userInput = '';
            this.selectedFile = '';

            setTimeout(() => {
                this.messages.push({
                    id: Date.now() + 1,
                    text: this.locale === 'mn' ? "EXE.AI: Систем боловсруулж байна..." : "EXE.AI: System is processing...",
                    isUser: false
                });
                this.saveAndScroll();
            }, 1000);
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
        }
    }));
});

Alpine.start();
