<x-dashboard-layout title="{{ $title }}">
    <!-- Markdown Parser & Highlight.js CSS/JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/highlight.js@11.9.0/styles/github-dark.min.css">
    <script src="https://cdn.jsdelivr.net/npm/marked@11.1.1/marked.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/highlight.js@11.9.0/lib/highlight.min.js"></script>

    <section class="assistant-page" x-data="aiAssistant()" x-init="init()">
        <!-- Mobile history overlay scrim -->
        <div class="assistant-history-scrim" x-show="showHistory" x-cloak @click="showHistory = false"></div>

        <div class="assistant-shell">
            <aside class="assistant-history-panel" :class="{ 'open': showHistory }">
                <div class="assistant-history-head">
                    <div>
                        <p class="eyebrow">AI help</p>
                        <h1>AI Assistant</h1>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" class="assistant-refresh" @click="refreshIcons()" aria-label="Refresh icons">
                            <i data-lucide="refresh-cw"></i>
                        </button>
                        <button type="button" class="assistant-history-close lg:hidden" @click="showHistory = false" aria-label="Close history">
                            <i data-lucide="x"></i>
                        </button>
                    </div>
                </div>

                <p class="assistant-history-copy">Ask coding questions, debug Laravel issues, or use it for general help.</p>

                <!-- Hidden json config moved inside aside so it is in the DOM -->
                <script type="application/json" id="assistant-config">
                    @json($assistantConfig)
                </script>

                <button type="button" class="assistant-new-chat" @click="newChat">
                    <i data-lucide="plus"></i>
                    <span>New Chat</span>
                </button>

                <div class="assistant-history-title">Conversations</div>

                <div class="assistant-conversation-list">
                    <template x-if="conversations.length === 0">
                        <p class="assistant-no-history">No conversations yet.</p>
                    </template>

                    <template x-for="conversation in conversations" :key="conversation.id">
                        <button
                            type="button"
                            class="assistant-conversation"
                            :class="{ active: conversation.id === activeConversationId }"
                            @click="loadConversation(conversation.id)"
                        >
                            <strong x-text="conversation.title"></strong>
                            <span x-text="conversation.updated_at || 'Just now'"></span>
                        </button>
                    </template>
                </div>
            </aside>

            <main class="assistant-chat">
                <header class="assistant-chat-head">
                    <div class="assistant-chat-title">
                        <button type="button" class="assistant-history-toggle lg:hidden icon-button" @click="showHistory = true" aria-label="Toggle history">
                            <i data-lucide="history"></i>
                        </button>
                        <div class="assistant-chat-icon">
                            <i data-lucide="bot"></i>
                        </div>
                        <div>
                            <h2>AI Assistant</h2>
                            <span x-text="loading ? 'Thinking...' : 'Ready'"></span>
                        </div>
                    </div>

                    <div class="assistant-chat-controls">
                        <select class="assistant-select" x-model="mode">
                            <option value="developer">Code help</option>
                            <option value="assistant">General help</option>
                        </select>
                        <select class="assistant-select" x-model="model">
                            <option value="auto">Auto fallback</option>
                            <template x-for="modelName in models" :key="modelName">
                                <option :value="modelName" x-text="modelName"></option>
                            </template>
                        </select>
                    </div>
                </header>

                <div class="assistant-messages" x-ref="messages">
                    <template x-if="messages.length === 0">
                        <div class="assistant-empty">
                            <i data-lucide="bot"></i>
                            <h2>Start a new conversation.</h2>
                            <p>Ask about this Laravel dashboard, request code help, or ask any general question.</p>
                        </div>
                    </template>

                    <template x-for="message in messages" :key="message.local_id || message.id">
                        <article class="assistant-message" :class="message.role">
                            <div class="assistant-avatar">
                                <i :data-lucide="message.role === 'user' ? 'user' : 'bot'"></i>
                            </div>
                            <div class="assistant-bubble">
                                <div class="assistant-meta">
                                    <strong x-text="message.role === 'user' ? 'You' : 'AI Assistant'"></strong>
                                    <span x-show="message.model" x-text="message.model"></span>
                                </div>
                                <div class="assistant-message-content" x-html="renderMarkdown(message.content)"></div>
                                <div class="assistant-context" x-show="message.context && message.context.length">
                                    <span>Context</span>
                                    <template x-for="path in message.context" :key="path">
                                        <code x-text="path"></code>
                                    </template>
                                </div>
                                <div class="message-actions">
                                    <template x-if="message.role === 'user'">
                                        <button type="button" class="message-action-btn" @click="editMessage(message)" title="Edit message">
                                            <i data-lucide="pencil"></i>
                                            <span>Edit</span>
                                        </button>
                                    </template>
                                    <button type="button" class="message-action-btn" @click="copyMessage(message.content, message.local_id || message.id)" title="Copy message">
                                        <i data-lucide="copy" x-show="copiedMessageId !== (message.local_id || message.id)"></i>
                                        <i data-lucide="check" class="text-emerald-500" x-show="copiedMessageId === (message.local_id || message.id)" x-cloak></i>
                                        <span x-text="copiedMessageId === (message.local_id || message.id) ? 'Copied' : 'Copy'"></span>
                                    </button>
                                </div>
                            </div>
                        </article>
                    </template>
                </div>

                <form class="assistant-composer" @submit.prevent="send">
                    <textarea x-model="draft" rows="3" placeholder="Type your question... (Enter to send, Shift+Enter for new line)" @keydown.enter.exact.prevent="$el.form.requestSubmit()"></textarea>
                    <button type="submit" class="assistant-send" :disabled="loading || draft.trim() === ''" aria-label="Send message">
                        <i data-lucide="send"></i>
                    </button>
                </form>

                <p class="assistant-error" x-show="error" x-text="error"></p>
            </main>
        </div>
    </section>

    <script>
        function aiAssistant() {
            return {
                messageEndpoint: '',
                newEndpoint: '',
                showEndpointTemplate: '',
                conversations: [],
                activeConversationId: null,
                messages: [],
                models: [],
                draft: '',
                mode: 'developer',
                model: 'auto',
                loading: false,
                error: '',
                showHistory: false,
                copiedMessageId: null,
                init() {
                    const config = JSON.parse(document.getElementById('assistant-config').textContent);

                    this.messageEndpoint = config.messageEndpoint;
                    this.newEndpoint = config.newEndpoint;
                    this.showEndpointTemplate = config.showEndpointTemplate;
                    this.conversations = config.conversations || [];
                    this.activeConversationId = config.activeConversationId;
                    this.messages = config.messages || [];
                    this.models = config.models || [];

                    const activeConversation = this.conversations.find((conversation) => conversation.id === this.activeConversationId);

                    if (activeConversation) {
                        this.mode = activeConversation.mode || 'developer';
                        this.model = activeConversation.model || 'auto';
                    }

                    this.$nextTick(() => {
                        this.scrollToBottom();
                        this.refreshIcons();
                        this.highlightCode();
                    });
                },
                async newChat() {
                    const payload = await this.request(this.newEndpoint, {});

                    this.upsertConversation(payload.conversation);
                    this.activeConversationId = payload.conversation.id;
                    this.messages = [];
                    this.mode = payload.conversation.mode || 'developer';
                    this.model = payload.conversation.model || 'auto';
                    this.error = '';
                    this.showHistory = false;
                    this.$nextTick(() => {
                        this.refreshIcons();
                        this.highlightCode();
                    });
                },
                async loadConversation(id) {
                    if (this.loading || id === this.activeConversationId) {
                        return;
                    }

                    const endpoint = this.showEndpointTemplate.replace('__ID__', id);
                    const payload = await this.request(endpoint, null, 'GET');

                    this.upsertConversation(payload.conversation);
                    this.activeConversationId = payload.conversation.id;
                    this.messages = payload.messages || [];
                    this.mode = payload.conversation.mode || 'developer';
                    this.model = payload.conversation.model || 'auto';
                    this.error = '';
                    this.showHistory = false;
                    this.$nextTick(() => {
                        this.scrollToBottom();
                        this.refreshIcons();
                        this.highlightCode();
                    });
                },
                async send() {
                    const message = this.draft.trim();

                    if (!message || this.loading) {
                        return;
                    }

                    const localMessage = {
                        local_id: Date.now(),
                        role: 'user',
                        content: message,
                    };

                    this.messages.push(localMessage);
                    this.draft = '';
                    this.loading = true;
                    this.error = '';
                    this.$nextTick(() => this.scrollToBottom());

                    try {
                        const payload = await this.request(this.messageEndpoint, {
                            message,
                            mode: this.mode,
                            model: this.model,
                            conversation_id: this.activeConversationId,
                        });

                        this.activeConversationId = payload.conversation.id;
                        this.upsertConversation(payload.conversation);

                        const localIndex = this.messages.findIndex((item) => item.local_id === localMessage.local_id);

                        if (localIndex >= 0) {
                            this.messages.splice(localIndex, 1, payload.user_message);
                        }

                        this.messages.push(payload.assistant_message);
                    } catch (error) {
                        this.error = error.message;
                        this.messages.push({
                            local_id: Date.now() + 1,
                            role: 'assistant',
                            content: error.message,
                        });
                    } finally {
                        this.loading = false;
                        this.$nextTick(() => {
                            this.scrollToBottom();
                            this.refreshIcons();
                            this.highlightCode();
                        });
                    }
                },
                async request(endpoint, body = {}, method = 'POST') {
                    const options = {
                        method,
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                    };

                    if (body !== null) {
                        options.headers['Content-Type'] = 'application/json';
                        options.body = JSON.stringify(body);
                    }

                    const response = await fetch(endpoint, options);
                    const payload = await response.json();

                    if (!response.ok) {
                        throw new Error(payload.message || 'AI request failed.');
                    }

                    return payload;
                },
                upsertConversation(conversation) {
                    const index = this.conversations.findIndex((item) => item.id === conversation.id);

                    if (index >= 0) {
                        this.conversations.splice(index, 1);
                    }

                    this.conversations.unshift(conversation);
                },
                scrollToBottom() {
                    if (this.$refs.messages) {
                        this.$refs.messages.scrollTop = this.$refs.messages.scrollHeight;
                    }
                },
                refreshIcons() {
                    if (window.lucide) {
                        window.lucide.createIcons();
                    }
                },
                renderMarkdown(content) {
                    if (typeof marked !== 'undefined') {
                        return marked.parse(content || '');
                    }
                    return content || '';
                },
                highlightCode() {
                    this.$nextTick(() => {
                        if (typeof hljs !== 'undefined') {
                            document.querySelectorAll('.assistant-messages pre code').forEach((block) => {
                                hljs.highlightElement(block);
                            });
                        }
                    });
                },
                copyMessage(content, id) {
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(content).then(() => {
                            this.copiedMessageId = id;
                            setTimeout(() => {
                                if (this.copiedMessageId === id) {
                                    this.copiedMessageId = null;
                                }
                            }, 2000);
                        }).catch(() => {
                            this.fallbackCopyText(content, id);
                        });
                    } else {
                        this.fallbackCopyText(content, id);
                    }
                },
                fallbackCopyText(text, id) {
                    const textArea = document.createElement("textarea");
                    textArea.value = text;
                    textArea.style.position = "fixed";
                    document.body.appendChild(textArea);
                    textArea.focus();
                    textArea.select();
                    try {
                        document.execCommand('copy');
                        this.copiedMessageId = id;
                        setTimeout(() => {
                            if (this.copiedMessageId === id) {
                                this.copiedMessageId = null;
                            }
                        }, 2000);
                    } catch (err) {
                        // ignore
                    }
                    document.body.removeChild(textArea);
                },
                editMessage(message) {
                    this.draft = message.content;
                    this.$nextTick(() => {
                        const textarea = document.querySelector('.assistant-composer textarea');
                        if (textarea) {
                            textarea.focus();
                        }
                    });
                },
            };
        }
    </script>
</x-dashboard-layout>
