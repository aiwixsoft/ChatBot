<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChatGPT Clone (Laravel + DeepSeek)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/styles/github-dark.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/highlight.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

    <style>
        body {
            font-family: system-ui, sans-serif;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-thumb {
            background: #555;
            border-radius: 4px;
        }

        .message.user {
            background-color: #2563eb;
            color: white;
            align-self: flex-end;
            border-bottom-right-radius: 0;
        }

        .message.ai {
            background-color: #2d2d2d;
            color: #e5e7eb;
            align-self: flex-start;
            border-bottom-left-radius: 0;
            padding-left: 3%;
            padding-right: 3%;
           
        }

        .chat-line {
            display: flex;
            flex-direction: column;
            width: fit-content;
            max-width: 80%;
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            margin-bottom: 1rem;
            word-break: break-word;
            position: relative;
        }

        pre {
            background-color: #0d1117 !important;
            color: #f1f1f1;
            border-radius: 0.5rem;
            padding: 1rem;
            overflow-x: auto;
            font-size: 0.9rem;
            margin-top: 0.5rem;
            margin-bottom: 0.5rem;
            position: relative;
        }

        code {
            font-family: "Fira Code", monospace;
        }

        .copy-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            background: rgba(255, 255, 255, 0.1);
            color: #ccc;
            border: none;
            font-size: 12px;
            padding: 2px 6px;
            border-radius: 4px;
            cursor: pointer;
        }

        .copy-btn:hover {
            color: white;
            background: rgba(255, 255, 255, 0.2);
        }

        .message.ai p,
        .message.ai ul,
        .message.ai ol {
            margin-bottom: 0.5rem;
        }

        .message.ai ul {
            list-style-type: disc;
            margin-left: 1.5rem;
        }

        .message.ai ol {
            list-style-type: decimal;
            margin-left: 1.5rem;
        }

        .message.ai blockquote {
            border-left: 3px solid #555;
            padding-left: 10px;
            color: #9ca3af;
            margin: 0.5rem 0;
        }
    </style>
</head>

<body class="bg-[#1e1e1e] text-gray-200 flex h-screen">

    <!-- Sidebar -->
    <div class="w-64 bg-[#202123] flex flex-col border-r border-gray-700">
        <div class="p-4 border-b border-gray-700">
            <button id="newChat" class="w-full bg-gray-700 hover:bg-gray-600 text-sm py-2 rounded-md">
                + New Chat
            </button>
        </div>
        <div class="p-3">
            <input id="searchChat" type="text" placeholder="Search chats..."
                class="w-full px-3 py-2 text-sm rounded-md bg-gray-800 text-gray-300 focus:outline-none">
        </div>
        <div id="chatHistory" class="flex-1 overflow-y-auto p-2 text-sm">
            <p class="text-gray-500 italic">No chats yet...</p>
        </div>
    </div>

    <!-- Chat Area -->
    <div class="flex-1 flex flex-col">
        <header class="p-4 border-b border-gray-700 text-center font-semibold bg-[#343541]">
            GCMS College Shabqadar
        </header>

        <div id="chatContainer" class="flex-1 overflow-y-auto p-6 flex flex-col bg-[#343541]">
            <div class="text-gray-400 text-sm text-center mb-4">Start chatting with Our custom mini ChatGPT</div>
        </div>

        <!-- Message Input -->
        <div class="p-4 border-t border-gray-700 bg-[#343541]">
            <form id="chatForm" class="flex space-x-2">
                <input id="messageInput" type="text" placeholder="Send a message..."
                    class="flex-1 px-4 py-2 bg-gray-800 text-gray-200 rounded-md focus:outline-none">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-md">Send</button>
            </form>
        </div>
    </div>

    <!-- jQuery + Chat Logic -->
    <script>
        $(function() {
            const chatContainer = $('#chatContainer');
            const input = $('#messageInput');
            const form = $('#chatForm');

            function scrollToBottom() {
                chatContainer.scrollTop(chatContainer[0].scrollHeight);
            }

            function addMessage(role, text) {
                const msg = $('<div>').addClass('chat-line message').addClass(role).html(text);
                chatContainer.append(msg);
                scrollToBottom();
                return msg;
            }

            // Markdown + Code Rendering
            function renderCodeFormatting(text) {
                // Convert markdown (bold, lists, etc.)
                let html = marked.parse(text);

                // Add copy buttons to code blocks
                html = html.replace(/<pre><code class="language-(.*?)">([\s\S]*?)<\/code><\/pre>/g,
                    function(_, lang, code) {
                        const decoded = $('<textarea/>').html(code).text();
                        return `
                            <div class="relative">
                                <button class="copy-btn" onclick="navigator.clipboard.writeText(\`${decoded.trim()}\`)">Copy</button>
                                <pre><code class="language-${lang}">${decoded}</code></pre>
                            </div>`;
                    });

                return html;
            }

            function typeMessage(element, text, speed = 20) {
                const formatted = renderCodeFormatting(text);
                const tempDiv = $('<div>').html(formatted);
                const nodes = tempDiv.contents().toArray();

                function typeNode(node) {
                    if (!node) {
                        hljs.highlightAll();
                        return;
                    }
                    if (node.nodeType === 3) {
                        const chars = node.textContent.split('');

                        function typeChar() {
                            if (chars.length) {
                                element.append(document.createTextNode(chars.shift()));
                                scrollToBottom();
                                setTimeout(typeChar, speed);
                            } else typeNode(nodes.shift());
                        }
                        typeChar();
                    } else if (node.nodeType === 1) {
                        const newEl = $(node.cloneNode(false));
                        element.append(newEl);
                        const subNodes = $(node).contents().toArray();
                        nodes.unshift(...subNodes);
                        typeNode(nodes.shift());
                        scrollToBottom();
                    } else typeNode(nodes.shift());
                }
                typeNode(nodes.shift());
            }

            form.on('submit', function(e) {
                e.preventDefault();
                const message = input.val().trim();
                if (!message) return;

                addMessage('user ml-auto', marked.parseInline(
                message)); // user message also supports markdown
                input.val('');
                const aiMsg = addMessage('ai', '<span class="text-gray-500">Thinking...</span>');

                $.ajax({
                    url: "{{ route('chat.send') }}",
                    method: 'POST',
                    data: {
                        message: message,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(res) {
                        const aiReply = res.choices?.[0]?.message?.content || 'No response.';
                        aiMsg.html('');
                        typeMessage(aiMsg, aiReply);
                    },
                    error: function() {
                        aiMsg.html(
                        '<span class="text-red-400">Error fetching response.</span>');
                    }
                });
            });

            $('#newChat').on('click', function() {
                chatContainer.html(
                    '<div class="text-gray-400 text-sm text-center mb-4">New chat started.</div>');
            });
        });
    </script>
</body>

</html>
