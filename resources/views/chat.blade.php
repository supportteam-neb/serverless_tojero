@extends('layouts.app')
@section('title', 'Edit '.($orgsettings->warranty ?? 'Warranty').' Claim')
@section('content')


<div class="chat-container">
    <div class="chat-header">
        📄 Document Chat
    </div>

    <div class="chat-body" id="chatBody"></div>

    <div class="chat-footer">
        <input id="question" placeholder="Ask anything from your documents…" autocomplete="off" />
        <button id="sendBtn" onclick="send()">Send</button>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
<script>
    const chatBody = document.getElementById('chatBody');
    const input = document.getElementById('question');
    const btn = document.getElementById('sendBtn');

    function scrollDown() {
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    function addMessage(text, type, sources = []) {
        const msg = document.createElement('div');
        msg.className = `message ${type}`;
        msg.innerHTML = marked.parse(text);

        if (sources.length) {
            const src = document.createElement('div');
            src.className = 'sources';
            src.innerHTML = '<strong>Sources:</strong>';

            sources.forEach(s => {
                const line = document.createElement('div');
                const a = document.createElement('a');

                a.href = s.url;
                a.target = '_blank';
                a.textContent = s.name;
                a.style.color = '#2563eb';
                a.style.textDecoration = 'underline';

                line.appendChild(a);
                src.appendChild(line);
            });

            msg.appendChild(src);
        }

        chatBody.appendChild(msg);
        scrollDown();
        return msg;
    }

    function addFeedback(logId) {

        const div = document.createElement('div');

        div.style.margin = "6px 0 18px 0";

        div.innerHTML = `
        <button class="feedback-btn" onclick="feedback(this,${logId},1)">👍🏼</button>
        <button class="feedback-btn" onclick="feedback(this,${logId},0)">👎🏼</button>
    `;

        chatBody.appendChild(div);
    }


    async function send() {
        const q = input.value.trim();
        if (!q) return;

        input.value = '';
        btn.disabled = true;

        addMessage(q, 'user');

        const typing = addMessage('Typing…', 'bot');
        typing.classList.add('typing');

        try {
            const res = await fetch('/chat/ask', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document
                        .querySelector('meta[name="csrf-token"]')
                        .content
                },
                body: JSON.stringify({ question: q })
            });

            const data = await res.json();
            typing.remove();

            //addMessage(data.answer, 'bot', data.sources || []);

            const msg = addMessage(data.answer, 'bot', data.sources || []);
            addFeedback(data.log_id);
        } catch (e) {
            typing.remove();
            addMessage('Error fetching answer.', 'bot');
        }

        btn.disabled = false;
    }

    async function feedback(btn, logId, rating){

        await fetch('/chat/feedback',{

            method:'POST',

            headers:{
                'Content-Type':'application/json',
                'X-CSRF-TOKEN':document
                    .querySelector('meta[name="csrf-token"]')
                    .content
            },

            body: JSON.stringify({
                log_id: logId,
                rating: rating
            })
        });

        // remove highlight from both buttons
        const buttons = btn.parentElement.querySelectorAll('.feedback-btn');
        buttons.forEach(b => b.classList.remove('active'));

        // highlight clicked button
        btn.classList.add('active');
    }

    input.addEventListener('keydown', e => {
        if (e.key === 'Enter') send();
    });

</script>

<style>

    .feedback-btn{
        border:none;
        background:transparent;
        font-size:20px;
        cursor:pointer;
        opacity:0.6;
        margin-right:6px;
    }

    .feedback-btn:hover{
        opacity:1;
    }

    .feedback-btn.active{
        background:#e5e7eb;
        border-radius:6px;
        opacity:1;
    }
.chat-container {
    width: 100%;
    max-width: 900px;
    display: flex;
    flex-direction: column;
    background: #fff;
    border: 1px solid #e5e7eb;
    margin: 0 auto 30px;
    height: 85vh;
    border-radius: 28px;
}

.chat-header {
    padding: 16px;
    font-weight: 600;
}

.chat-body {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
    background: #f9fafb;
}

.message {
    max-width: 75%;
    padding: 12px 16px;
    margin-bottom: 14px;
    border-radius: 14px;
    white-space: ;
    line-height: 1.4;
}
.message.bot p {
    margin-bottom: 5px;
}

.user {
    background: #e5e7eb;
    color: #000;
    margin-left: auto;
    border-bottom-right-radius: 4px;
}

.bot {
    background: #fff;
    color: #111827;
    margin-right: auto;
    border-bottom-left-radius: 4px;
}

.sources {
    margin-top: 8px;
    font-size: 12px;
    color: #374151;
}

.sources div {
    margin-top: 4px;
}
.chat-footer {
    padding: 14px;
    display: flex;
    gap: 10px;
}

.chat-footer input {
    flex: 1;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    outline: none;
    font-size: 16px;
}

.chat-footer button {
    background: #2E2E2E;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 0 20px;
    font-weight: 500;
    cursor: pointer;
    /* border: 1px solid #e5e7eb; */
}

.message.bot h1 {
    font-size: 20px;
}
.message.bot h2 {
    font-size: 18px;
}
.message.bot li {
    margin: 5px 0;
}

        .chat-footer button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .typing {
            font-style: italic;
            opacity: 0.7;
        }
        @media only screen and (max-width: 1000px) {
        .chat-container {
            height: 85vh;
            width: 98%;
        }
    }
            @media only screen and (max-width: 900px) {
        .chat-container {
            height: 85vh;
            width: 98%;
        }
    }
        @media only screen and (max-width: 500px) {
        .chat-container {
            height: 85vh !important;
            width: 98%;
            margin: 0 auto 0px;
        }
        .message {
    max-width: 90%;

}
    }
         @media only screen and (max-width: 400px) {
        .chat-container {
            height: 90vh !important;
            width: 98%;
            margin: 0 auto 0px;
        }
        }
    </style>


@endsection
