<!-- ═══════════ COMPACT CIRCULAR HUMAN BOT & INTER-LINKED SEARCH CONCIERGE ═══════════ -->
<script>
    function humanBotChat() {
        return {
            visible: true,
            chatOpen: false,
            currentAdvisorIdx: 0,
            advisors: [
                { name: 'Ishika', title: 'Client Concierge & Advisory', avatar: @json(asset('assets/images/advisor-ishika.jpg')), prompt: 'Ishika is available for you' },
                { name: 'Maya', title: 'Pre-Construction Specialist', avatar: @json(asset('assets/images/advisor-maya.jpg')), prompt: 'Maya is available for you' },
                { name: 'Liam', title: 'Client Advisory Desk', avatar: @json(asset('assets/images/advisor-liam.jpg')), prompt: 'Liam is available for you' }
            ],
            cities: ['Caledon', 'Mississauga', 'Oakville', 'Milton', 'Brampton', 'Oshawa', 'Pickering', 'Ajax'],
            budgets: ['Under $750K', '$750K - $1M', '$1M - $1.5M', '$1.5M - $2M', '$2M+'],
            houseTypes: ['Detached', 'Semi-Detached', 'Townhome', 'Bungalow', 'Condominium'],
            step: 'city',
            selectedCity: '',
            selectedBudget: '',
            selectedHouseType: '',
            messages: [
                { sender: 'bot', text: "Hello, welcome to Ethereal Estates. I'm here to assist you with pricing, floor plans, and community site plans for premier Ontario residences." },
                { sender: 'bot', text: 'Are you looking for a specific community or city?' }
            ],
            inputMsg: '',
            leadEmail: '',
            leadPhone: '',
            leadStep: false,
            connecting: false,
            init() {
                setInterval(() => {
                    if (!this.chatOpen) {
                        this.currentAdvisorIdx = (this.currentAdvisorIdx + 1) % this.advisors.length;
                    }
                }, 4500);
            },
            scrollToBottom() {
                this.$nextTick(() => {
                    const scrollArea = this.$refs.chatScroll;
                    if (scrollArea) scrollArea.scrollTop = scrollArea.scrollHeight;
                });
            },
            toggleChat() {
                this.chatOpen = !this.chatOpen;
                if (this.chatOpen) this.scrollToBottom();
            },
            buildSearchUrl() {
                const params = new URLSearchParams();
                if (this.selectedCity) params.set('search', this.selectedCity);
                if (this.selectedBudget) params.set('price_range', this.selectedBudget);
                if (this.selectedHouseType) params.set('type', this.selectedHouseType);
                const qs = params.toString();
                return @json(route('pre-construction')) + (qs ? '?' + qs : '');
            },
            chooseCity(city) {
                this.selectedCity = city;
                this.messages.push({ sender: 'user', text: city });
                this.step = 'budget';
                this.leadStep = false;
                this.scrollToBottom();
                setTimeout(() => {
                    this.messages.push({ sender: 'bot', text: 'Great! What is your budget range for ' + city + '?' });
                    this.scrollToBottom();
                }, 300);
            },
            chooseBudget(budget) {
                this.selectedBudget = budget;
                this.messages.push({ sender: 'user', text: budget });
                this.step = 'house_type';
                this.leadStep = false;
                this.scrollToBottom();
                setTimeout(() => {
                    this.messages.push({ sender: 'bot', text: 'Got it. Which house type are you looking for?' });
                    this.scrollToBottom();
                }, 300);
            },
            chooseHouseType(type) {
                this.selectedHouseType = type;
                this.messages.push({ sender: 'user', text: type });
                this.step = 'done';
                this.leadStep = false;
                this.scrollToBottom();
                setTimeout(() => {
                    this.messages.push({
                        sender: 'bot',
                        text: "Perfect! I've prepared your personalized search for " + type + ' homes in ' + (this.selectedCity || 'Ontario') + ' (' + (this.selectedBudget || 'All Budgets') + ').',
                        searchUrl: this.buildSearchUrl()
                    });
                    this.scrollToBottom();
                }, 300);
            },
            requestAdvisor() {
                this.messages.push({ sender: 'user', text: 'Speak with the Advisor' });
                this.scrollToBottom();
                setTimeout(() => {
                    const activeAdvisor = this.advisors[this.currentAdvisorIdx].name;
                    this.messages.push({
                        sender: 'bot',
                        text: activeAdvisor + ' is ready to assist you with VIP pricing & floor plans. Share your email or phone below:'
                    });
                    this.leadStep = true;
                    this.scrollToBottom();
                }, 350);
            },
            sendUserMessage() {
                const msg = this.inputMsg;
                if (!msg || !msg.trim()) return;
                this.inputMsg = '';

                if (this.step === 'city') {
                    this.chooseCity(msg.trim());
                    return;
                }
                if (this.step === 'budget') {
                    this.chooseBudget(msg.trim());
                    return;
                }
                if (this.step === 'house_type') {
                    this.chooseHouseType(msg.trim());
                    return;
                }

                this.messages.push({ sender: 'user', text: msg });
                this.scrollToBottom();
                setTimeout(() => {
                    this.messages.push({
                        sender: 'bot',
                        text: 'Click below to search "' + msg.trim() + '" or connect with ' + this.advisors[this.currentAdvisorIdx].name + '.',
                        searchUrl: @json(route('pre-construction')) + '?search=' + encodeURIComponent(msg.trim())
                    });
                    this.leadStep = true;
                    this.scrollToBottom();
                }, 400);
            },
            submitLead() {
                if (!this.leadEmail && !this.leadPhone) return;

                this.connecting = true;
                fetch(@json(route('inquiries.contact')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        first_name: 'Chat Visitor (' + this.advisors[this.currentAdvisorIdx].name + ')',
                        email: this.leadEmail || 'chat-lead@etherealestates.ca',
                        phone: this.leadPhone || '',
                        message: 'Chatbot Criteria — City: ' + (this.selectedCity || 'Any') + ', Budget: ' + (this.selectedBudget || 'Any') + ', House Type: ' + (this.selectedHouseType || 'Any') + '. Messages: ' + this.messages.map(m => m.sender + ': ' + m.text).join(' | ')
                    })
                })
                .then(r => r.json())
                .then(() => {
                    this.connecting = false;
                    this.leadStep = false;
                    this.messages.push({
                        sender: 'bot',
                        text: 'Thank you! ' + this.advisors[this.currentAdvisorIdx].name + ' has received your details and will reach out shortly.'
                    });
                    this.leadEmail = '';
                    this.leadPhone = '';
                    this.scrollToBottom();
                })
                .catch(() => {
                    this.connecting = false;
                    this.leadStep = false;
                    this.messages.push({
                        sender: 'bot',
                        text: 'Thank you! Our advisory team has been notified and will reach out to you.'
                    });
                    this.scrollToBottom();
                });
            }
        };
    }
</script>

<div x-data="humanBotChat()"
     x-cloak
     x-show="visible"
     class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 select-none">

    <!-- ═══════════ COMPACT CHAT BOX ═══════════ -->
    <div x-show="chatOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-4"
         class="absolute bottom-16 right-0 w-[86vw] sm:w-[310px] bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden flex flex-col h-[400px] max-h-[72vh] z-50 text-gray-800">

        <!-- Header -->
        <div class="bg-[#0b2112] text-white px-3.5 py-2.5 flex items-center justify-between border-b border-[#c5983e]/30 shrink-0">
            <div class="flex items-center gap-2.5">
                <div class="relative w-9 h-9 rounded-full overflow-hidden border border-[#c5983e] shrink-0">
                    <img :src="advisors[currentAdvisorIdx].avatar"
                         :alt="advisors[currentAdvisorIdx].name"
                         class="w-full h-full object-cover" />
                    <span class="absolute bottom-0 right-0 w-2 h-2 bg-green-500 border border-white rounded-full"></span>
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <h4 class="font-fragment text-xs uppercase tracking-wider text-white font-medium" x-text="advisors[currentAdvisorIdx].name"></h4>
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    </div>
                    <p class="text-[9px] uppercase tracking-wider text-[#c5983e] font-sans" x-text="advisors[currentAdvisorIdx].title"></p>
                </div>
            </div>
            <button type="button"
                    @click="chatOpen = false"
                    class="text-white/60 hover:text-white transition-colors p-1 rounded-full hover:bg-white/10 cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Chat messages scroll area -->
        <div class="flex-1 overflow-y-auto p-3 space-y-2.5 bg-[#faf9f6]" x-ref="chatScroll">
            <template x-for="(msg, index) in messages" :key="index">
                <div class="flex flex-col" :class="msg.sender === 'user' ? 'items-end' : 'items-start'">
                    <div class="max-w-[88%] rounded-xl px-3 py-2 text-[11px] font-light leading-relaxed shadow-xs"
                         :class="msg.sender === 'user'
                            ? 'bg-[#0b2112] text-white rounded-br-none'
                            : 'bg-white text-gray-800 border border-gray-200/80 rounded-bl-none'">
                        <p x-text="msg.text"></p>
                        <template x-if="msg.searchUrl">
                            <a :href="msg.searchUrl"
                               class="mt-2 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#c5983e] hover:bg-[#b08432] text-white text-[10px] uppercase tracking-wider font-semibold transition-colors">
                                <span>View Matching Results</span>
                                <i class="fa-solid fa-arrow-up rotate-45 text-[9px]"></i>
                            </a>
                        </template>
                    </div>
                </div>
            </template>

            <!-- Guided Step Chips (City -> Budget -> House Type) -->
            <template x-if="step === 'city' && !leadStep">
                <div class="flex flex-wrap gap-1.5 pt-1">
                    <template x-for="city in cities" :key="city">
                        <button type="button"
                                @click="chooseCity(city)"
                                class="text-[10px] px-2.5 py-1 rounded-full bg-white hover:bg-[#c5983e] hover:text-white border border-gray-200 text-gray-700 transition-colors cursor-pointer"
                                x-text="city"></button>
                    </template>
                </div>
            </template>

            <template x-if="step === 'budget' && !leadStep">
                <div class="flex flex-wrap gap-1.5 pt-1">
                    <template x-for="budget in budgets" :key="budget">
                        <button type="button"
                                @click="chooseBudget(budget)"
                                class="text-[10px] px-2.5 py-1 rounded-full bg-white hover:bg-[#c5983e] hover:text-white border border-gray-200 text-gray-700 transition-colors cursor-pointer"
                                x-text="budget"></button>
                    </template>
                </div>
            </template>

            <template x-if="step === 'house_type' && !leadStep">
                <div class="flex flex-wrap gap-1.5 pt-1">
                    <template x-for="ht in houseTypes" :key="ht">
                        <button type="button"
                                @click="chooseHouseType(ht)"
                                class="text-[10px] px-2.5 py-1 rounded-full bg-white hover:bg-[#c5983e] hover:text-white border border-gray-200 text-gray-700 transition-colors cursor-pointer"
                                x-text="ht"></button>
                    </template>
                </div>
            </template>

            <!-- Lead Capture Form within Chat -->
            <template x-if="leadStep">
                <div class="bg-white border border-[#c5983e]/40 rounded-xl p-2.5 space-y-2 shadow-sm">
                    <p class="text-[10px] uppercase tracking-wider font-semibold text-[#c5983e]">
                        Direct Advisor Connect
                    </p>
                    <input type="email"
                           x-model="leadEmail"
                           placeholder="Your email address *"
                           class="w-full text-[11px] px-2.5 py-1.5 bg-gray-50 border border-gray-200 rounded focus:border-[#c5983e] focus:outline-none" />
                    <input type="tel"
                           x-model="leadPhone"
                           placeholder="Phone number (optional)"
                           class="w-full text-[11px] px-2.5 py-1.5 bg-gray-50 border border-gray-200 rounded focus:border-[#c5983e] focus:outline-none" />
                    <button type="button"
                            @click="submitLead()"
                            :disabled="connecting"
                            class="w-full py-1.5 bg-[#c5983e] hover:bg-[#b08432] text-white text-[10px] uppercase tracking-wider font-semibold rounded transition-colors cursor-pointer inline-flex items-center justify-center gap-1.5">
                        <span x-text="connecting ? 'Connecting...' : 'Request Connection'"></span>
                        <i x-show="!connecting" class="fa-solid fa-arrow-up rotate-45 text-[9px]"></i>
                    </button>
                </div>
            </template>
        </div>

        <!-- Option: ONLY Speak with the Advisor -->
        <div class="px-3 py-1.5 bg-white border-t border-gray-100 flex items-center justify-center shrink-0">
            <button type="button"
                    @click="requestAdvisor()"
                    class="w-full text-[10px] uppercase tracking-wider bg-gray-50 hover:bg-[#c5983e]/15 border border-gray-200 text-gray-800 px-3 py-1.5 rounded-full transition-colors cursor-pointer inline-flex items-center justify-center gap-1.5 font-medium">
                <i class="fa-solid fa-headset text-[#c5983e] text-[10px]"></i>
                <span>Speak with the Advisor</span>
            </button>
        </div>

        <!-- Chat Input Form -->
        <div class="p-2.5 bg-white border-t border-gray-100 flex items-center gap-2 shrink-0">
            <input type="text"
                   x-model="inputMsg"
                   @keydown.enter.prevent="sendUserMessage()"
                   placeholder="Type city, budget, or question..."
                   class="flex-1 text-[11px] px-3 py-2 bg-gray-50 border border-gray-200 rounded-full focus:outline-none focus:border-[#c5983e] focus:bg-white text-gray-800" />
            <button type="button"
                    @click="sendUserMessage()"
                    class="w-8 h-8 rounded-full bg-[#0b2112] hover:bg-[#c5983e] text-white flex items-center justify-center transition-colors cursor-pointer shrink-0">
                <i class="fa-solid fa-paper-plane text-[11px]"></i>
            </button>
        </div>

    </div>

    <!-- ═══════════ COMPACT TRIGGER BUTTON & SPEECH PILL ═══════════ -->
    <div class="flex items-center gap-2.5 cursor-pointer group" @click="toggleChat()">
        <div class="hidden sm:flex items-center bg-white/95 backdrop-blur-md border border-gray-200 shadow-lg rounded-full py-1.5 px-3 gap-1.5 transition-all duration-300 group-hover:scale-105">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
            <span class="text-[11px] font-medium text-gray-800 tracking-wide transition-opacity duration-300"
                  x-text="advisors[currentAdvisorIdx].prompt">
            </span>
            <i class="fa-solid fa-comment-dots text-[11px] text-[#c5983e]"></i>
        </div>

        <div class="relative w-12 h-12 rounded-full overflow-hidden border-2 border-[#c5983e] shadow-xl bg-[#0b2112] group-hover:scale-105 transition-transform duration-300 ring-2 ring-[#c5983e]/20">
            <img :src="advisors[currentAdvisorIdx].avatar"
                 :alt="advisors[currentAdvisorIdx].name"
                 class="w-full h-full object-cover transition-all duration-500" />
            <span class="absolute bottom-0.5 right-0.5 w-2.5 h-2.5 rounded-full bg-emerald-500 border border-white"></span>
        </div>
    </div>

</div>
