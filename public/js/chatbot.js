const openChat = document.getElementById('openChat');
const closeChat = document.getElementById('closeChat');
const chatBox = document.getElementById('chatBox');
const chatInput = document.getElementById('chatInput');
const sendChat = document.getElementById('sendChat');
const chatMessages = document.getElementById('chatMessages');

openChat.addEventListener('click', async () => {
    chatBox.classList.remove('hidden');

    await loadChatHistory();
    const quickQuestions = document.getElementById('quickQuestions');
    if (quickQuestions) {
        quickQuestions.classList.remove('hidden');
    }

    chatInput.focus();
});

closeChat.addEventListener('click', () => {
    chatBox.classList.add('hidden');
});

sendChat.addEventListener('click', sendMessage);

chatInput.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
        sendMessage();
    }
});

async function loadChatHistory() {
    try {
        let token = localStorage.getItem("token");
        const res = await fetch('/api/chat/history', {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });

        if (res.status === 401) {
            window.location.href = '/login';
            return;
        }

        const messages = await res.json();

        // CHỈ XÓA HISTORY
        chatMessages.innerHTML = '';

        if (!messages.length) {
            chatMessages.innerHTML = `
                <div class="bg-gray-100 rounded-lg px-3 py-2 text-sm mr-8">
                    Xin chào 👋<br>
                    Tôi có thể giúp bạn giải đáp các vấn đề về nghỉ phép.
                </div>
            `;
        } else {
            messages.forEach(message => {
                addMessage(
                    message.message,
                    message.role === 'user' ? 'user' : 'bot'
                );
            });
        }

        chatMessages.scrollTop = chatMessages.scrollHeight;

    } catch (error) {
        console.error(error);
    }
}

async function sendMessage() {

    const message = chatInput.value.trim();

    if (!message) {
        return;
    }

    // Ẩn câu hỏi gợi ý
    const quickQuestions = document.getElementById('quickQuestions');

    if (quickQuestions) {
        quickQuestions.remove();
    }

    addMessage(message, 'user');

    chatInput.value = '';

    const loading = addMessage('Đang suy nghĩ...', 'bot');

    try {
        let token = localStorage.getItem("token");
        const res = await fetch('/api/chat', {
            method: 'POST',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'Authorization': `Bearer ${token}`
            },

            body: JSON.stringify({
                message: message
            })
        });

        const data = await res.json();

        loading.remove();

        if (!res.ok) {
            addMessage(
                data.message ?? 'Có lỗi xảy ra.',
                'bot'
            );
            return;
        }

        addMessage(data.message, 'bot');

    } catch (error) {

        loading.remove();

        addMessage(
            'Không thể kết nối đến hệ thống.',
            'bot'
        );

        console.error(error);
    }
}

function addMessage(message, type) {

    const div = document.createElement('div');

    if (type === 'user') {

        div.className =
            'bg-blue-600 text-white rounded-lg px-3 py-2 text-sm ml-10';

    } else {

        div.className =
            'bg-gray-100 text-gray-800 rounded-lg px-3 py-2 text-sm mr-10';
    }

    div.innerText = message;

    chatMessages.appendChild(div);

    chatMessages.scrollTop = chatMessages.scrollHeight;

    return div;
}

function askQuickQuestion(question) {
    chatInput.value = question;
    sendMessage();
}