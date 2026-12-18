{{-- Lightweight, dependency-free FAQ chatbot. Pure client-side keyword
     matching (no API keys, no external service) so it works immediately
     on any deployment, including the free Render tier. --}}
<style>[x-cloak] { display: none !important; }</style>

<div x-data="luxeChatbot()" class="fixed bottom-5 right-5 z-50">
    {{-- Floating toggle button --}}
    <button @click="open = !open"
            class="w-14 h-14 rounded-full bg-neutral-900 dark:bg-gold-500 text-white dark:text-neutral-900 shadow-lg flex items-center justify-center text-2xl hover:scale-105 transition-transform">
        <span x-show="!open">💬</span>
        <span x-show="open" x-cloak>✕</span>
    </button>

    {{-- Chat panel --}}
    <div x-show="open" x-cloak x-transition
         class="absolute bottom-16 right-0 w-80 sm:w-96 h-[28rem] bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-700 shadow-2xl flex flex-col">

        <div class="bg-neutral-900 dark:bg-gold-500 text-white dark:text-neutral-900 px-4 py-3">
            <div class="font-serif text-base">Luxe Assistant</div>
            <div class="text-[11px] opacity-75">Usually replies instantly</div>
        </div>

        <div x-ref="messageList" class="flex-1 overflow-y-auto px-3 py-3 space-y-2 text-sm">
            <template x-for="(msg, index) in messages" :key="index">
                <div :class="msg.from === 'bot' ? 'flex justify-start' : 'flex justify-end'">
                    <div :class="msg.from === 'bot'
                            ? 'bg-neutral-100 dark:bg-neutral-800 text-neutral-800 dark:text-neutral-100'
                            : 'bg-neutral-900 dark:bg-gold-500 text-white dark:text-neutral-900'"
                         class="max-w-[85%] px-3 py-2 rounded-lg whitespace-pre-line" x-text="msg.text"></div>
                </div>
            </template>
        </div>

        <div class="border-t border-neutral-200 dark:border-neutral-700 p-2 flex flex-wrap gap-1">
            <template x-for="quick in quickReplies" :key="quick">
                <button @click="send(quick)" type="button"
                        class="text-[10px] px-2 py-1 border border-neutral-300 dark:border-neutral-700 text-neutral-500 dark:text-neutral-400 hover:border-gold-500 hover:text-gold-600 dark:hover:text-gold-400 rounded-full">
                    <span x-text="quick"></span>
                </button>
            </template>
        </div>

        <form @submit.prevent="send(input); input = ''" class="border-t border-neutral-200 dark:border-neutral-700 p-2 flex gap-2">
            <input type="text" x-model="input" placeholder="Ask a question..."
                   class="flex-1 text-sm border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 rounded-md">
            <button type="submit" class="px-3 bg-neutral-900 dark:bg-gold-500 text-white dark:text-neutral-900 text-xs uppercase tracking-wide rounded-md">
                Send
            </button>
        </form>
    </div>
</div>

<script>
    function luxeChatbot() {
        return {
            open: false,
            input: '',
            quickReplies: ['Shipping', 'Returns', 'Track order', 'Coupons', 'Become a seller'],
            messages: [
                { from: 'bot', text: "Hi! I'm the Luxe Assistant 👋 Ask me about shipping, returns, order tracking, coupons, or selling on Luxe Marketplace." },
            ],

            rules: [
                { keys: ['shipping', 'delivery', 'deliver', 'arrive'], reply: "Orders are typically dispatched within 1-2 business days. You'll get an email update whenever your order status changes." },
                { keys: ['return', 'refund', 'exchange'], reply: "We offer a 7-day return window on eligible items — see the full policy on our Returns page (link in the footer)." },
                { keys: ['track', 'status', 'order'], reply: "You can see live status for every order under \"My Orders\" in the account menu once you're logged in." },
                { keys: ['coupon', 'discount', 'code', 'promo'], reply: "Check the Cart or Checkout page — any active coupon code can be applied there, and the discount is shown before you pay." },
                { keys: ['seller', 'sell', 'vendor', 'become'], reply: "To sell on Luxe Marketplace, register an account and choose \"Sell\" as your account type — you'll get your own seller dashboard to list products." },
                { keys: ['payment', 'pay', 'cod', 'card'], reply: "We support Cash on Delivery, Card, and Wallet payment methods at checkout." },
                { keys: ['contact', 'human', 'support', 'help', 'agent'], reply: "For anything I can't answer, please use the Contact page — our team replies by email." },
                { keys: ['hi', 'hello', 'hey', 'salam'], reply: "Hello! How can I help you today?" },
                { keys: ['thank', 'thanks', 'shukriya'], reply: "You're welcome! Anything else I can help with?" },
            ],

            send(text) {
                text = (text || '').trim();
                if (!text) return;

                this.messages.push({ from: 'user', text });
                this.scrollDown();

                const reply = this.matchReply(text);
                setTimeout(() => {
                    this.messages.push({ from: 'bot', text: reply });
                    this.scrollDown();
                }, 350);
            },

            matchReply(text) {
                const lower = text.toLowerCase();
                for (const rule of this.rules) {
                    if (rule.keys.some(k => lower.includes(k))) {
                        return rule.reply;
                    }
                }
                return "I'm not totally sure about that one — could you try rephrasing, or reach our team on the Contact page?";
            },

            scrollDown() {
                this.$nextTick(() => {
                    const el = this.$refs.messageList;
                    if (el) el.scrollTop = el.scrollHeight;
                });
            },
        }
    }
</script>
